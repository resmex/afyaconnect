<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use App\Models\LabBooking;
use App\Models\Pharmacy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClinicalRecordController extends Controller
{
    public function labResult(Request $request, LabBooking $labBooking)
    {
        abort_unless($labBooking->result_file_path, 404);
        $user = $request->user();
        $allowed = (int) $labBooking->patient_id === (int) $user->id;
        $allowed = $allowed || ($user->role === 'doctor' && (int) $labBooking->appointment?->doctor_id === (int) $user->doctorProfile?->id);
        $allowed = $allowed || ($user->role === 'nurse' && $labBooking->appointment?->nurseRequests()->where('provider_id', $user->id)->exists());
        $allowed = $allowed || ($user->role === 'lab_admin' && (int) $labBooking->lab_id === (int) Lab::where('admin_user_id', $user->id)->value('id'));
        abort_unless($allowed, 403);

        abort_unless(Storage::disk('local')->exists($labBooking->result_file_path), 404);
        return Storage::disk('local')->download($labBooking->result_file_path, 'lab-result-'.$labBooking->id.'.pdf');
    }
}
