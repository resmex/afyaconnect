<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PrescriptionController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        abort_unless($user->role === 'doctor', 403);

        $doctor = $user->doctorProfile;

        $scripts = Prescription::with('patient')
            ->where('doctor_id', $doctor?->id)
            ->latest()
            ->get();

        $qrScript = $scripts->firstWhere('status', 'active') ?? $scripts->first();

        return view('doctor.scripts', [
            'user' => $user,
            'doctor' => $doctor,
            'scripts' => $scripts,
            'qrScript' => $qrScript,
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        abort_unless($user->role === 'doctor', 403);

        $doctor = $user->doctorProfile;

        $validated = $request->validate([
            'patient_id' => ['required', 'exists:users,id'],
            'medicine' => ['required', 'string', 'max:150'],
            'dosage' => ['required', 'string', 'max:150'],
            'duration' => ['required', 'string', 'max:50'],
            'instructions' => ['nullable', 'string', 'max:500'],
        ]);

        $patient = User::findOrFail($validated['patient_id']);

        $ref = 'RX-' . now()->format('ymd') . '-' . strtoupper(Str::random(5));

        Prescription::create([
            'doctor_id' => $doctor?->id,
            'patient_id' => $patient->id,
            'medicine' => $validated['medicine'],
            'dosage' => $validated['dosage'],
            'duration' => $validated['duration'],
            'instructions' => $validated['instructions'] ?? null,
            'ref' => $ref,
            'status' => 'active',
            'signed_at' => now(),
        ]);

        return redirect()
            ->route('doctor.scripts')
            ->with('status', 'Prescription signed and sent to ' . $patient->first_name . ' ' . $patient->last_name . '.');
    }
}