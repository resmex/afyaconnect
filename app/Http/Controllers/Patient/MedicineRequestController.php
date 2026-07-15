<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\MedicineRequestFormRequest;
use App\Models\Medicine;
use App\Models\MedicineRequest;
use App\Models\Payment;
use App\Models\Pharmacy;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MedicineRequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = $request->user()->medicineRequests()
            ->with(['pharmacy', 'medicine', 'payment'])
            ->latest()
            ->paginate(10);

        return view('patient.medicine-requests.index', compact('requests'));
    }

    public function create(Request $request)
    {
        $pharmacies = Pharmacy::where('is_active', true)->orderBy('name')->get();
        $medicines  = Medicine::where('is_active', true)->with('pharmacy')->orderBy('name')->get();
        $sessionLat = $request->session()->get('user_latitude');
        $sessionLng = $request->session()->get('user_longitude');

        return view('patient.medicine-requests.create', compact('pharmacies', 'medicines', 'sessionLat', 'sessionLng'));
    }

    public function store(MedicineRequestFormRequest $request, FileUploadService $uploader)
    {
        try {
            $data = $request->validated();
            $data['patient_id'] = $request->user()->id;
            $data['reference']  = $this->generateReference();

            if ($request->hasFile('prescription')) {
                $data['prescription_path'] = $uploader->storePrivate(
                    $request->file('prescription'),
                    'prescriptions'
                );
            }

            // Compute price if medicine is from catalog
            if (!empty($data['medicine_id'])) {
                $medicine = Medicine::find($data['medicine_id']);
                if ($medicine && ($medicine->price ?? 0) > 0) {
                    $qty = max(1, (int) ($data['quantity'] ?? 1));
                    $data['price'] = $medicine->price * $qty;
                }
            }

            $req = MedicineRequest::create($data);

            if (($req->price ?? 0) > 0) {
                $payment = Payment::create([
                    'user_id'      => $request->user()->id,
                    'payable_type' => 'medicine-request',
                    'payable_id'   => $req->id,
                    'amount'       => $req->price,
                    'currency'     => 'TZS',
                    'status'       => 'pending',
                    'reference'    => Payment::generateReference(),
                ]);

                return redirect()->route('payments.show', $payment)
                    ->with('info', 'Request submitted! Please complete payment to confirm your medicine order.');
            }

            return redirect()->route('patient.medicine-requests.index')
                ->with('success', 'Medicine request submitted. The pharmacy will respond shortly.');
        } catch (\Exception $e) {
            Log::error('Medicine request failed', ['error' => $e->getMessage(), 'user_id' => $request->user()->id]);
            return back()->with('error', 'Request failed. Please try again.')->withInput();
        }
    }

    public function cancel(MedicineRequest $medicineRequest, Request $request)
    {
        if ($medicineRequest->patient_id !== $request->user()->id) {
            abort(403);
        }

        if (! in_array($medicineRequest->status, ['pending', 'accepted'])) {
            return back()->with('error', 'This order cannot be cancelled at this stage.');
        }

        try {
            $medicineRequest->update(['status' => 'cancelled']);
            return redirect()->route('patient.medicine-requests.index')->with('success', 'Request cancelled.');
        } catch (\Exception $e) {
            Log::error('Medicine request cancellation failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Could not cancel request.');
        }
    }

    private function generateReference(): string
    {
        $prefix  = 'RX-' . now()->format('Ymd') . '-';
        $todayCount = MedicineRequest::whereDate('created_at', today())->count() + 1;
        return $prefix . str_pad($todayCount, 4, '0', STR_PAD_LEFT);
    }
}
