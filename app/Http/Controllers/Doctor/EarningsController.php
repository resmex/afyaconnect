<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Wallet;
use Illuminate\Http\Request;

class EarningsController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        abort_unless($user->role === 'doctor', 403);

        $doctor = $user->doctorProfile;

        $completedQuery = Appointment::where('doctor_id', $doctor?->id)
            ->where('status', 'completed');

        $thisMonth = (clone $completedQuery)
            ->whereYear('scheduled_at', now()->year)
            ->whereMonth('scheduled_at', now()->month)
            ->sum('consultation_fee');

        $pendingPayout = (clone $completedQuery)
            ->where('payment_status', 'pending')
            ->sum('consultation_fee');

        $completedCount = (clone $completedQuery)
            ->whereYear('scheduled_at', now()->year)
            ->whereMonth('scheduled_at', now()->month)
            ->count();

        $avgConsult = $completedCount > 0
            ? $thisMonth / $completedCount
            : 0;

        $dailyEarnings = collect(range(6, 0))->map(function ($daysAgo) use ($doctor) {
            $date = now()->subDays($daysAgo);

            $amount = Appointment::where('doctor_id', $doctor?->id)
                ->where('status', 'completed')
                ->whereDate('scheduled_at', $date)
                ->sum('consultation_fee');

            return [
                'label' => $date->format('D'),
                'amount' => $amount,
            ];
        })->toArray();

        return view('doctor.earnings', [
            'user' => $user,
            'doctor' => $doctor,
            'thisMonth' => $thisMonth,
            'pendingPayout' => $pendingPayout,
            'avgConsult' => $avgConsult,
            'dailyEarnings' => $dailyEarnings,
            'walletBalance' => (float) Wallet::firstOrCreate(['user_id' => $user->id], ['balance' => 0, 'currency' => 'TZS'])->balance,
        ]);
    }
}
