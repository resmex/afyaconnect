<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Facility;
use App\Models\LabBooking;
use App\Models\MedicineRequest;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $stats = [
            'total_users'       => User::count(),
            'patients'          => User::where('role', 'patient')->count(),
            'doctors'           => User::where('role', 'doctor')->count(),
            'nurses'            => User::where('role', 'nurse')->count(),
            'therapists'        => User::where('role', 'therapist')->count(),
            'facilities'        => Facility::count(),
            'appointments'      => Appointment::count(),
            'service_requests'  => ServiceRequest::count(),
            'lab_bookings'      => LabBooking::count(),
            'medicine_requests' => MedicineRequest::count(),
            'pending_approvals' => User::whereIn('role', ['doctor', 'nurse', 'therapist'])->count(),
        ];

        $recentUsers = User::latest()->limit(10)->get();

        $recentAppointments = Appointment::with(['patient', 'facility'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.home', compact('stats', 'recentUsers', 'recentAppointments'));
    }

    public function users(Request $request)
    {
        $role  = $request->query('role');
        $users = User::when($role, fn ($q) => $q->where('role', $role))
            ->latest()
            ->paginate(20);

        return view('admin.users', compact('users', 'role'));
    }
}
