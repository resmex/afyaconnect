<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\AppNotification;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class PaymentSettlementService
{
    public function settle(Payment $payment): bool
    {
        return DB::transaction(function () use ($payment) {
            $locked = Payment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($locked->status !== 'paid' || $locked->wallet_credited_at) return false;

            $recipient = $this->recipientFor($locked);
            if (! $recipient) return false;

            $wallet = Wallet::firstOrCreate(['user_id' => $recipient->id], ['balance' => 0, 'currency' => $locked->currency ?: 'TZS']);
            $wallet = Wallet::query()->lockForUpdate()->findOrFail($wallet->id);
            $newBalance = (float) $wallet->balance + (float) $locked->amount;
            $reference = 'CREDIT-' . $locked->reference;

            $transaction = WalletTransaction::firstOrCreate(['reference' => $reference], [
                'wallet_id' => $wallet->id,
                'payment_id' => $locked->id,
                'type' => 'credit',
                'amount' => $locked->amount,
                'balance_after' => $newBalance,
                'description' => $locked->getDescription(),
                'metadata' => ['payer_user_id' => $locked->user_id, 'method' => $locked->method],
            ]);

            $wallet->update(['balance' => $newBalance]);
            $locked->update(['recipient_user_id' => $recipient->id, 'wallet_credited_at' => now()]);

            if ($transaction->wasRecentlyCreated) {
                AppNotification::create([
                    'user_id' => $recipient->id,
                    'title' => 'Payment received',
                    'body' => 'TZS ' . number_format((float) $locked->amount) . ' was added to your AfyaConnect wallet.',
                    'type' => 'success',
                    'data' => ['payment_id' => $locked->id],
                ]);
            }
            return true;
        });
    }

    private function recipientFor(Payment $payment): ?User
    {
        $payable = $payment->getPayable();
        $userId = match ($payment->payable_type) {
            'appointment' => $payable?->provider_id ?? $payable?->doctor?->user_id ?? $payable?->facility?->admin_user_id,
            'lab-booking' => $payable?->lab?->admin_user_id,
            'medicine-request' => $payable?->pharmacy?->admin_user_id,
            'service-request' => $payable?->provider_id,
            default => null,
        };
        return $userId ? User::find($userId) : null;
    }
}
