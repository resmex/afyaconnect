<?php

namespace App\Http\Controllers\Lab;

use App\Http\Controllers\Controller;
use App\Models\Lab;
use App\Models\LabBooking;
use App\Models\LabTest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function home(Request $request)
    {
        $user = $request->user();
        $lab  = Lab::where('admin_user_id', $user->id)->first();

        $bookings = LabBooking::when($lab, fn ($q) => $q->where('lab_id', $lab->id))
            ->with(['patient', 'labTest', 'payment'])
            ->latest()
            ->paginate(15);

        $stats = [
            'pending'   => LabBooking::when($lab, fn ($q) => $q->where('lab_id', $lab->id))->where('status', 'pending')->count(),
            'active'    => LabBooking::when($lab, fn ($q) => $q->where('lab_id', $lab->id))->whereIn('status', ['accepted', 'sample_collected', 'processing'])->count(),
            'completed' => LabBooking::when($lab, fn ($q) => $q->where('lab_id', $lab->id))->where('status', 'completed')->count(),
            'tests'     => LabTest::when($lab, fn ($q) => $q->where('lab_id', $lab->id))->count(),
        ];

        return view('lab.home', compact('user', 'lab', 'bookings', 'stats'));
    }

    public function acceptBooking(LabBooking $booking)
    {
        try {
            $booking->update(['status' => 'accepted']);
            return back()->with('success', 'Booking accepted.');
        } catch (\Exception $e) {
            Log::error('Lab booking accept failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Could not update booking.');
        }
    }

    public function rejectBooking(LabBooking $booking)
    {
        try {
            $booking->update(['status' => 'rejected']);
            return back()->with('success', 'Booking rejected.');
        } catch (\Exception $e) {
            Log::error('Lab booking reject failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Could not update booking.');
        }
    }

    public function completeBooking(LabBooking $booking)
    {
        try {
            $booking->update(['status' => 'completed']);
            return back()->with('success', 'Booking marked as completed.');
        } catch (\Exception $e) {
            Log::error('Lab booking complete failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Could not complete booking.');
        }
    }
}
