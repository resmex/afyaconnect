<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\MedicineRequest;
use App\Models\Pharmacy;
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

        $requests = MedicineRequest::when($pharmacy, fn ($q) => $q->where('pharmacy_id', $pharmacy->id))
            ->with(['patient', 'medicine', 'payment'])
            ->latest()
            ->paginate(15);

        $stats = [
            'pending'   => MedicineRequest::when($pharmacy, fn ($q) => $q->where('pharmacy_id', $pharmacy->id))->where('status', 'pending')->count(),
            'active'    => MedicineRequest::when($pharmacy, fn ($q) => $q->where('pharmacy_id', $pharmacy->id))->whereIn('status', ['accepted', 'processing', 'ready_for_pickup', 'out_for_delivery'])->count(),
            'completed' => MedicineRequest::when($pharmacy, fn ($q) => $q->where('pharmacy_id', $pharmacy->id))->where('status', 'completed')->count(),
            'medicines' => Medicine::when($pharmacy, fn ($q) => $q->where('pharmacy_id', $pharmacy->id))->count(),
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
        try {
            $req->update(['status' => $status]);
            return back()->with('success', $msg);
        } catch (\Exception $e) {
            Log::error('Medicine request status update failed', ['id' => $req->id, 'status' => $status, 'error' => $e->getMessage()]);
            return back()->with('error', 'Could not update request status.');
        }
    }
}
