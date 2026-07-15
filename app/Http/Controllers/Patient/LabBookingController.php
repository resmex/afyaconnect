<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\LabBookingRequest;
use App\Models\Lab;
use App\Models\LabBooking;
use App\Models\LabTest;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LabBookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = $request->user()->labBookings()
            ->with(['lab', 'labTest', 'payment'])
            ->latest()
            ->paginate(10);

        return view('patient.lab-bookings.index', compact('bookings'));
    }

    public function create(Request $request)
    {
        $labs = Lab::where('is_active', true)->with('tests')->orderBy('name')->get();
        $sessionLat = $request->session()->get('user_latitude');
        $sessionLng = $request->session()->get('user_longitude');

        return view('patient.lab-bookings.create', compact('labs', 'sessionLat', 'sessionLng'));
    }

    public function store(LabBookingRequest $request)
    {
        try {
            $data = $request->validated();
            $data['patient_id'] = $request->user()->id;

            if ($data['lab_test_id'] ?? null) {
                $test = LabTest::find($data['lab_test_id']);
                if ($test) {
                    if (empty($data['test_name'])) {
                        $data['test_name'] = $test->name;
                    }
                    if (($test->price ?? 0) > 0) {
                        $data['price'] = $test->price;
                    }
                }
            }

            $booking = LabBooking::create($data);

            if (($booking->price ?? 0) > 0) {
                $payment = Payment::create([
                    'user_id'      => $request->user()->id,
                    'payable_type' => 'lab-booking',
                    'payable_id'   => $booking->id,
                    'amount'       => $booking->price,
                    'currency'     => 'TZS',
                    'status'       => 'pending',
                    'reference'    => Payment::generateReference(),
                ]);

                return redirect()->route('payments.show', $payment)
                    ->with('info', 'Booking submitted! Please complete payment to confirm your lab test.');
            }

            return redirect()->route('patient.lab-bookings.index')
                ->with('success', 'Lab booking submitted successfully. The lab will confirm shortly.');
        } catch (\Exception $e) {
            Log::error('Lab booking failed', ['error' => $e->getMessage(), 'user_id' => $request->user()->id]);
            return back()->with('error', 'Booking failed. Please try again.')->withInput();
        }
    }

    public function cancel(LabBooking $labBooking, Request $request)
    {
        if ($labBooking->patient_id !== $request->user()->id) {
            abort(403);
        }

        try {
            $labBooking->update(['status' => 'cancelled']);
            return redirect()->route('patient.lab-bookings.index')->with('success', 'Lab booking cancelled.');
        } catch (\Exception $e) {
            Log::error('Lab booking cancellation failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Could not cancel booking.');
        }
    }
}
