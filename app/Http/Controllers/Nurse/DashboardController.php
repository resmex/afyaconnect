<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function home(Request $request)
    {
        $user = $request->user();

        $pendingRequests = ServiceRequest::where('service_type', 'nurse')
            ->where('status', 'pending')
            ->with(['requester', 'payment'])
            ->latest()
            ->limit(10)
            ->get();

        $myJobs = $user->assignedServiceRequests()
            ->with(['requester', 'payment'])
            ->whereIn('status', ['accepted', 'on_the_way', 'arrived'])
            ->latest()
            ->get();

        $stats = [
            'new_jobs'  => $pendingRequests->count(),
            'active'    => $myJobs->count(),
            'completed' => $user->assignedServiceRequests()->where('status', 'completed')->count(),
        ];

        return view('nurse.home', compact('user', 'pendingRequests', 'myJobs', 'stats'));
    }
}
