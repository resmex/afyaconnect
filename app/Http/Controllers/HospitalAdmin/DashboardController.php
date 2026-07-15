<?php

namespace App\Http\Controllers\HospitalAdmin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $facilities = Facility::whereIn('type', ['hospital', 'clinic'])->withCount('services')->get();

        $stats = [
            'total_appointments' => Appointment::count(),
            'pending'            => Appointment::where('status', 'pending')->count(),
            'confirmed'          => Appointment::where('status', 'confirmed')->count(),
            'completed'          => Appointment::where('status', 'completed')->count(),
            'doctors'            => User::where('role', 'doctor')->count(),
            'nurses'             => User::where('role', 'nurse')->count(),
        ];

        $recentAppointments = Appointment::with(['patient', 'facility', 'service'])
            ->latest()
            ->limit(10)
            ->get();

        return view('hospital.home', compact('facilities', 'stats', 'recentAppointments'));
    }
}
