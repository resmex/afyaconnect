<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\MedicineRequest;
use App\Models\Pharmacy;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    private function pharmacy(Request $request): ?Pharmacy
    {
        return Pharmacy::where('admin_user_id', $request->user()->id)->first();
    }

    public function index(Request $request)
    {
        $pharmacy = $this->pharmacy($request);

        $prescriptions = MedicineRequest::with(['patient', 'medicine'])
            ->whereNotNull('prescription_path')
            ->when($pharmacy, fn ($q) => $q->where('pharmacy_id', $pharmacy->id))
            ->latest()
            ->paginate(20);

        return view('pharmacy.scripts', compact('prescriptions', 'pharmacy'));
    }

    /**
     * Show a specific medicine request by its reference (e.g. RX-20260701-0001) or numeric id.
     * Accepts either format — the scan page may send either.
     */
    public function show(Request $request, string $ref)
    {
        // Normalise: strip whitespace, uppercase
        $ref = strtoupper(trim($ref));

        // Look up by reference string first, then fall back to numeric id
        $prescription = MedicineRequest::with(['patient', 'medicine', 'pharmacy'])
            ->where('reference', $ref)
            ->orWhere(function ($q) use ($ref) {
                if (is_numeric($ref)) {
                    $q->where('id', (int) $ref);
                }
            })
            ->first();

        if (! $prescription) {
            return response()->view('pharmacy.prescription-show', [
                'prescription' => null,
                'notFound'     => true,
                'ref'          => $ref,
            ], 404);
        }

        return view('pharmacy.prescription-show', compact('prescription'));
    }

    public function dispense(Request $request, string $ref)
    {
        $ref = strtoupper(trim($ref));

        $prescription = MedicineRequest::where('reference', $ref)
            ->orWhere(function ($q) use ($ref) {
                if (is_numeric($ref)) {
                    $q->where('id', (int) $ref);
                }
            })
            ->first();

        if (! $prescription) {
            return back()->with('error', "Request {$ref} not found.");
        }

        try {
            $prescription->update(['status' => 'completed']);
            return redirect()->route('pharmacy.scripts.show', $prescription->reference ?? $prescription->id)
                ->with('success', "Request {$ref} marked as dispensed.");
        } catch (\Exception $e) {
            return back()->with('error', 'Could not update status.');
        }
    }
}
