<?php

namespace App\Http\Controllers\Therapist;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $availableJobs = ServiceRequest::whereIn('service_type', ['therapist', 'physiotherapist'])
            ->where('status', 'pending')
            ->latest()
            ->get();

        $myJobs = $user->assignedServiceRequests()
            ->latest()
            ->get();

        return view('therapist.jobs', compact('user', 'availableJobs', 'myJobs'));
    }

    public function accept(Request $request, ServiceRequest $job)
    {
        $user = $request->user();

        $job->update([
            'provider_id'   => $user->id,
            'provider_role' => 'therapist',
            'status'        => 'accepted',
        ]);

        return redirect()->route('therapist.jobs')->with('status', 'Session accepted.');
    }

    public function complete(Request $request, ServiceRequest $job)
    {
        abort_unless($job->provider_id === $request->user()->id, 403);

        $job->update(['status' => 'completed']);

        return redirect()->route('therapist.jobs')->with('status', 'Session marked as completed.');
    }
}
