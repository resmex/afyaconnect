<?php

namespace App\Services;

use App\Models\HomeServiceRequest;
use App\Models\ProviderPayout;
use App\Models\Review;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Models\Wallet;

class EarningsService
{
    /**
     * Earnings summary for any provider.
     * Uses HomeServiceRequest for nurse/home-care providers
     * and ServiceRequest for therapists/physiotherapists.
     */
    public function forProvider(User $user): array
    {
        // Therapists use ServiceRequest; everyone else uses HomeServiceRequest
        $useServiceRequest = in_array($user->role, ['therapist', 'physiotherapist']);

        if ($useServiceRequest) {
            $thisWeek = ServiceRequest::where('provider_id', $user->id)
                ->where('status', 'completed')
                ->whereBetween('updated_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->sum('price');

            $jobsDone = ServiceRequest::where('provider_id', $user->id)
                ->where('status', 'completed')
                ->count();
        } else {
            $thisWeek = HomeServiceRequest::where('provider_id', $user->id)
                ->where('status', 'completed')
                ->whereBetween('updated_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->sum('price');

            $jobsDone = HomeServiceRequest::where('provider_id', $user->id)
                ->where('status', 'completed')
                ->count();
        }

        $avgRating = Review::where('reviewable_type', User::class)
            ->where('reviewable_id', $user->id)
            ->avg('rating');

        $pendingPayout = ProviderPayout::where('provider_id', $user->id)
            ->where('status', 'pending')
            ->orderByDesc('created_at')
            ->first();

        return [
            'walletBalance' => (float) Wallet::firstOrCreate(['user_id' => $user->id], ['balance' => 0, 'currency' => 'TZS'])->balance,
            'thisWeek'      => (float) ($thisWeek ?? 0),
            'jobsDone'      => (int) $jobsDone,
            'rating'        => $avgRating ? round((float) $avgRating, 1) : null,
            'pendingPayout' => $pendingPayout,
        ];
    }
}
