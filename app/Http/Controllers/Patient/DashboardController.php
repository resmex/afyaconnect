<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $upcomingAppointments = $user->appointments()
            ->with(['facility', 'service'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->limit(5)
            ->get();

        $recentServiceRequests = $user->serviceRequests()
            ->latest()
            ->limit(3)
            ->get();

        $stats = [
            'appointments'    => $user->appointments()->count(),
            'service_requests'=> $user->serviceRequests()->count(),
            'lab_bookings'    => $user->labBookings()->count(),
        ];

        return view('patient.home', compact('user', 'upcomingAppointments', 'recentServiceRequests', 'stats'));
    }
}
