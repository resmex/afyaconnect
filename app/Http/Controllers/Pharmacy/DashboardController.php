<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\MedicineRequest;
use App\Models\Pharmacy;
use App\Models\AppNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    private function pharmacy(Request $request): ?Pharmacy
    {
        return Pharmacy::where('admin_user_id', $request->user()->id)->first();
    }

    public function home(Request $request)
    {
        $user     = $request->user();
        $pharmacy = $this->pharmacy($request);

        $requests = MedicineRequest::when($pharmacy, fn ($q) => $q->where('pharmacy_id', $pharmacy->id), fn ($q) => $q->whereRaw('1 = 0'))
            ->with(['patient', 'medicine', 'payment'])
            ->latest()
            ->paginate(15);

        $stats = [
            'pending'   => $pharmacy ? MedicineRequest::where('pharmacy_id', $pharmacy->id)->where('status', 'pending')->count() : 0,
            'active'    => $pharmacy ? MedicineRequest::where('pharmacy_id', $pharmacy->id)->whereIn('status', ['accepted', 'processing', 'ready_for_pickup', 'out_for_delivery'])->count() : 0,
            'completed' => $pharmacy ? MedicineRequest::where('pharmacy_id', $pharmacy->id)->where('status', 'completed')->count() : 0,
            'medicines' => $pharmacy ? Medicine::where('pharmacy_id', $pharmacy->id)->count() : 0,
        ];

        return view('pharmacy.home', compact('user', 'pharmacy', 'requests', 'stats'));
    }

    // ── Status transitions ────────────────────────────────────────────────────

    public function acceptRequest(MedicineRequest $medicineRequest)
    {
        return $this->transition($medicineRequest, 'accepted', 'Request accepted.');
    }

    public function rejectRequest(MedicineRequest $medicineRequest)
    {
        return $this->transition($medicineRequest, 'rejected', 'Request rejected.');
    }

    public function markProcessing(MedicineRequest $medicineRequest)
    {
        return $this->transition($medicineRequest, 'processing', 'Order is now being processed.');
    }

    public function markReady(MedicineRequest $medicineRequest)
    {
        return $this->transition($medicineRequest, 'ready_for_pickup', 'Order marked as ready for pickup.');
    }

    public function markOutForDelivery(MedicineRequest $medicineRequest)
    {
        return $this->transition($medicineRequest, 'out_for_delivery', 'Order is out for delivery.');
    }

    public function markCompleted(MedicineRequest $medicineRequest)
    {
        return $this->transition($medicineRequest, 'completed', 'Order marked as completed.');
    }

    private function transition(MedicineRequest $req, string $status, string $msg)
    {
        abort_unless((int) $req->pharmacy_id === (int) Pharmacy::where('admin_user_id', auth()->id())->value('id'), 403);
        try {
            $req->update(['status' => $status]);
            AppNotification::create(['user_id' => $req->patient_id, 'title' => 'Pharmacy order updated', 'body' => $req->medicine_name.' is now '.str_replace('_', ' ', $status).'.', 'type' => 'pharmacy', 'data' => ['medicine_request_id' => $req->id]]);
            return back()->with('success', $msg);
        } catch (\Exception $e) {
            Log::error('Medicine request status update failed', ['id' => $req->id, 'status' => $status, 'error' => $e->getMessage()]);
            return back()->with('error', 'Could not update request status.');
        }
    }
}
