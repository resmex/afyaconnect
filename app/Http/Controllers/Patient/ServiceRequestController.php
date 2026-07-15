<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceRequestFormRequest;
use App\Models\SavedAddress;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ServiceRequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = $request->user()->serviceRequests()
            ->with(['provider', 'payment'])
            ->latest()
            ->paginate(10);

        return view('patient.service-requests.index', compact('requests'));
    }

    public function create(Request $request)
    {
        $savedAddresses = $request->user()->savedAddresses()->orderByDesc('is_default')->get();
        $sessionLat = $request->session()->get('user_latitude');
        $sessionLng = $request->session()->get('user_longitude');

        return view('patient.service-requests.create', compact('savedAddresses', 'sessionLat', 'sessionLng'));
    }

    public function store(ServiceRequestFormRequest $request)
    {
        try {
            $data = $request->validated();
            $data['requester_id'] = $request->user()->id;

            ServiceRequest::create($data);

            return redirect()->route('patient.service-requests.index')
                ->with('success', 'Service request submitted. We will connect you with a provider soon.');
        } catch (\Exception $e) {
            Log::error('Service request failed', ['error' => $e->getMessage(), 'user_id' => $request->user()->id]);
            return back()->with('error', 'Request failed. Please try again.')->withInput();
        }
    }

    public function cancel(ServiceRequest $serviceRequest, Request $request)
    {
        if ($serviceRequest->requester_id !== $request->user()->id) {
            abort(403);
        }

        if (!in_array($serviceRequest->status, ['pending', 'accepted'])) {
            return back()->with('error', 'This request cannot be cancelled anymore.');
        }

        try {
            $serviceRequest->update(['status' => 'cancelled']);
            return redirect()->route('patient.service-requests.index')->with('success', 'Request cancelled.');
        } catch (\Exception $e) {
            Log::error('Service request cancellation failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Could not cancel request.');
        }
    }
}
