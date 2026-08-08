<?php

namespace App\Http\Controllers\Lab;

use App\Http\Controllers\Controller;
use App\Models\Lab;
use App\Models\LabBooking;
use App\Models\LabTest;
use App\Models\AppNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function home(Request $request)
    {
        $user = $request->user();
        $lab  = Lab::where('admin_user_id', $user->id)->first();

        $bookings = LabBooking::when($lab, fn ($q) => $q->where('lab_id', $lab->id), fn ($q) => $q->whereRaw('1 = 0'))
            ->with(['patient', 'labTest', 'payment'])
            ->latest()
            ->paginate(15);

        $stats = [
            'pending'   => $lab ? LabBooking::where('lab_id', $lab->id)->where('status', 'pending')->count() : 0,
            'active'    => $lab ? LabBooking::where('lab_id', $lab->id)->whereIn('status', ['accepted', 'sample_collected', 'processing'])->count() : 0,
            'completed' => $lab ? LabBooking::where('lab_id', $lab->id)->where('status', 'completed')->count() : 0,
            'tests'     => $lab ? LabTest::where('lab_id', $lab->id)->count() : 0,
        ];

        return view('lab.home', compact('user', 'lab', 'bookings', 'stats'));
    }

    public function acceptBooking(LabBooking $booking)
    {
        $this->authorizeBooking($booking);
        try {
            $booking->update(['status' => 'accepted']);
            $this->notifyPatient($booking, 'accepted');
            return back()->with('success', 'Booking accepted.');
        } catch (\Exception $e) {
            Log::error('Lab booking accept failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Could not update booking.');
        }
    }

    public function rejectBooking(LabBooking $booking)
    {
        $this->authorizeBooking($booking);
        try {
            $booking->update(['status' => 'rejected']);
            $this->notifyPatient($booking, 'rejected');
            return back()->with('success', 'Booking rejected.');
        } catch (\Exception $e) {
            Log::error('Lab booking reject failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Could not update booking.');
        }
    }

    public function completeBooking(LabBooking $booking)
    {
        $this->authorizeBooking($booking);
        if (! $booking->result_file_path) {
            return back()->with('error', 'Upload the signed PDF result before completing this test.');
        }
        try {
            $booking->update(['status' => 'completed']);
            $this->notifyPatient($booking, 'completed');
            return back()->with('success', 'Booking marked as completed.');
        } catch (\Exception $e) {
            Log::error('Lab booking complete failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Could not complete booking.');
        }
    }

    private function authorizeBooking(LabBooking $booking): void
    {
        abort_unless((int) $booking->lab_id === (int) Lab::where('admin_user_id', auth()->id())->value('id'), 403);
    }

    private function notifyPatient(LabBooking $booking, string $status): void
    {
        AppNotification::create(['user_id' => $booking->patient_id, 'title' => 'Laboratory booking updated', 'body' => $booking->test_name.' is now '.$status.'.', 'type' => 'lab', 'data' => ['lab_booking_id' => $booking->id]]);
    }
}
