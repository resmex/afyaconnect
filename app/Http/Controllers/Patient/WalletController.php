<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    // Shows the Wallet & Payments page
    public function index(Request $request)
    {
        $user = $request->user();

        $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['balance' => 0, 'currency' => 'TZS']);
        $transactions = $wallet->transactions()->latest()->limit(20)->get();

        return view('patient.wallet', [
            'balance'            => (float) $wallet->balance,
            'transactions'       => $transactions,
            'phone'              => $user->phone ?? '+255 712 345 678',
            'spentThisMonth'     => 16500,
            'savedWithInsurance' => 38000,
        ]);
    }

    // Handles the "Top up" modal form submit
    public function topup(Request $request)
    {
        $request->validate([
            'amount'      => 'required|numeric|min:1000',
            'mpesa_phone' => 'required|regex:/^\+255[0-9]{9}$/',
        ], [
            'amount.required'      => 'Please enter an amount.',
            'amount.min'           => 'Minimum top-up is TSh 1,000.',
            'mpesa_phone.required' => 'Please enter your M-Pesa number.',
            'mpesa_phone.regex'    => 'Phone must be in the format +255 7XX XXX XXX.',
        ]);

        // TODO: trigger the actual M-Pesa STK Push API call here.
        // For now we just simulate success and redirect back.

        return redirect()
            ->route('patient.wallet')
            ->with('status', 'Top-up request sent! Check your phone to approve the M-Pesa payment.');
    }
}
