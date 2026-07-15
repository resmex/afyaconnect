<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function home(Request $request)
    {
        $user   = $request->user();
        $doctor = $user->doctorProfile;

        $todayAppointments = Appointment::with(['patient', 'facility'])
            ->where('provider_id', $user->id)
            ->whereDate('scheduled_at', today())
            ->orderBy('scheduled_at')
            ->get();

        $pendingAppointments = Appointment::with(['patient', 'facility'])
            ->where('provider_id', $user->id)
            ->where('status', 'pending')
            ->latest()
            ->limit(10)
            ->get();

        $stats = [
            'today'     => $todayAppointments->count(),
            'week'      => Appointment::where('provider_id', $user->id)->whereBetween('scheduled_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'completed' => Appointment::where('provider_id', $user->id)->where('status', 'completed')->count(),
            'pending'   => Appointment::where('provider_id', $user->id)->where('status', 'pending')->count(),
        ];

        return view('doctor.home', compact('user', 'doctor', 'todayAppointments', 'pendingAppointments', 'stats'));
    }
}
