<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\HomeServiceRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NurseController extends Controller
{
    public function index(Request $request)
    {
        $appointments = $request->user()->appointments()->whereIn('status', ['confirmed', 'completed'])->latest()->get();
        return view('patient.nurse', compact('appointments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service' => ['required', 'in:vitals_check,wound_dressing,iv_injection,elderly_care'],
            'address' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'appointment_id' => ['nullable', 'exists:appointments,id'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if (! empty($validated['appointment_id'])) {
            abort_unless($request->user()->appointments()->whereKey($validated['appointment_id'])->exists(), 403);
        }

        $nearest = User::where('role', 'nurse')
            ->whereHas('nurseProfile', fn ($query) => $query->where('is_verified', true)->where('available', true))
            ->whereNotNull('latitude')->whereNotNull('longitude')->get()
            ->sortBy(fn (User $nurse) => $this->distanceKm((float) $validated['latitude'], (float) $validated['longitude'], (float) $nurse->latitude, (float) $nurse->longitude))
            ->first();

        $labels = ['vitals_check' => 'Vitals check', 'wound_dressing' => 'Wound dressing', 'iv_injection' => 'IV / Injection', 'elderly_care' => 'Elderly care'];
        $prices = ['vitals_check' => 15000, 'wound_dressing' => 25000, 'iv_injection' => 30000, 'elderly_care' => 50000];

        $job = DB::transaction(fn () => HomeServiceRequest::create([
            'patient_id' => $request->user()->id,
            'appointment_id' => $validated['appointment_id'] ?? null,
            'provider_id' => $nearest?->id,
            'service_type' => 'nurse',
            'task' => $labels[$validated['service']],
            'address' => $validated['address'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'status' => $nearest ? 'accepted' : 'pending',
            'price' => $prices[$validated['service']],
            'notes' => $validated['notes'] ?? null,
        ]));

        if ($nearest) {
            AppNotification::create(['user_id' => $nearest->id, 'title' => 'New nearby nurse assignment', 'body' => $job->task.' for '.$request->user()->name.'.', 'type' => 'service', 'data' => ['home_service_request_id' => $job->id]]);
        }

        return redirect()->route('patient.nurse')->with('status', $nearest
            ? 'Nearest registered nurse assigned: '.$nearest->name.'.'
            : 'Request saved. No nurse with a registered location is currently available.');
    }

    private function distanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earth = 6371;
        $dLat = deg2rad($lat2 - $lat1); $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;
        return $earth * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
