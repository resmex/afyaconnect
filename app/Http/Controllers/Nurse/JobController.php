<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Models\HomeServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        abort_unless($user->role === 'nurse', 403);

        $availableJobs = HomeServiceRequest::with(['patient', 'appointment.labBookings', 'appointment.prescriptions'])
            ->where('service_type', 'nurse')
            ->where('status', 'pending')
            ->latest()
            ->get();

        $myJobs = HomeServiceRequest::with(['patient', 'appointment.labBookings', 'appointment.prescriptions'])
            ->where('provider_id', $user->id)
            ->latest()
            ->get();

        return view('nurse.jobs', [
            'user' => $user,
            'availableJobs' => $availableJobs,
            'myJobs' => $myJobs,
        ]);
    }

    public function accept(Request $request, HomeServiceRequest $job)
    {
        $user = $request->user();

        abort_unless($user->role === 'nurse', 403);

        DB::transaction(function () use ($job, $user) {
            $locked = HomeServiceRequest::lockForUpdate()->findOrFail($job->id);
            abort_unless($locked->status === 'pending' && $locked->provider_id === null, 409, 'This job has already been assigned.');
            $locked->update(['provider_id' => $user->id, 'status' => 'accepted']);
        });

        return redirect()
            ->route('nurse.jobs')
            ->with('status', 'Job accepted successfully.');
    }

    public function complete(Request $request, HomeServiceRequest $job)
    {
        $user = $request->user();

        abort_unless($user->role === 'nurse', 403);
        abort_unless($job->provider_id === $user->id, 403);

        $job->update([
            'status' => 'completed',
        ]);

        return redirect()
            ->route('nurse.jobs')
            ->with('status', 'Job marked as completed.');
    }
}
