<?php

namespace App\Http\Controllers\Therapist;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $pendingRequests = ServiceRequest::whereIn('service_type', ['therapist', 'physiotherapist'])
            ->where('status', 'pending')
            ->with('requester')
            ->latest()
            ->limit(10)
            ->get();

        $myJobs = $user->assignedServiceRequests()
            ->with('requester')
            ->whereIn('status', ['accepted', 'on_the_way', 'arrived'])
            ->latest()
            ->get();

        $stats = [
            'completed' => $user->assignedServiceRequests()->where('status', 'completed')->count(),
            'active'    => $myJobs->count(),
            'pending'   => $pendingRequests->count(),
        ];

        return view('therapist.home', compact('user', 'pendingRequests', 'myJobs', 'stats'));
    }
}
