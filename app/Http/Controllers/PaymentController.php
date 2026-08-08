<?php

namespace App\Http\Controllers;

use App\Http\Requests\InitiatePaymentRequest;
use App\Models\Payment;
use App\Models\AppNotification;
use App\Services\BiasharaPayService;
use App\Services\PaymentSettlementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function show(Request $request, Payment $payment)
    {
        abort_if($payment->user_id !== $request->user()->id, 403);

        if ($payment->status === 'paid') {
            return redirect()->route($payment->getRedirectRoute())
                ->with('success', 'Payment already confirmed.');
        }

        $payable = $payment->getPayable();
        $user    = $request->user();

        return view('payments.show', compact('payment', 'payable', 'user'));
    }

    public function pay(InitiatePaymentRequest $request, Payment $payment)
    {
        abort_if($payment->user_id !== $request->user()->id, 403);

        if ($payment->status === 'paid') {
            return redirect()->route($payment->getRedirectRoute())
                ->with('success', 'Payment already confirmed.');
        }

        $methods = [
            'airtel_money' => 'Airtel Money',
            'mixx_by_yas'  => 'Mixx by Yas',
            'mpesa'        => 'M-Pesa',
            'halopesa'     => 'HaloPesa',
            'bank'         => 'Bank payment',
        ];
        $method = $request->string('method')->toString();

        if ($method === 'bank') {
            $trxId = 'DEMO-BANK-' . strtoupper(bin2hex(random_bytes(4)));
            $cardNumber = $request->string('card_number')->toString();
            $lastFour = substr($cardNumber, -4);
            $cardBrand = match (true) {
                str_starts_with($cardNumber, '4') => 'Visa',
                preg_match('/^(5[1-5]|2[2-7])/', $cardNumber) === 1 => 'Mastercard',
                str_starts_with($cardNumber, '34'), str_starts_with($cardNumber, '37') => 'American Express',
                default => 'Bank card',
            };

            DB::transaction(function () use ($payment, $trxId, $cardBrand, $lastFour) {
                $payment->update([
                    'method'             => 'bank',
                    'status'             => 'paid',
                    'trx_id'             => $trxId,
                    'provider_reference' => $trxId,
                    'paid_at'            => now(),
                    'payment_url'        => null,
                    'raw_response'       => array_merge($payment->raw_response ?? [], [
                        'bank_demo' => [
                            'status' => 'paid',
                            'card_brand' => $cardBrand,
                            'card_last_four' => $lastFour,
                            'processed_at' => now()->toIso8601String(),
                        ],
                    ]),
                ]);

                if ($payment->payable_type === 'appointment') {
                    $payment->getPayable()?->update(['payment_status' => 'paid']);
                }
            });

            app(PaymentSettlementService::class)->settle($payment->fresh());
            $this->notifyPayer($payment->fresh());

            return redirect()->route($payment->getRedirectRoute())->with(
                'success',
                'Bank payment completed successfully. Reference: ' . $trxId
            );
        }

        try {
            $result = app(BiasharaPayService::class)->initiate(
                $payment,
                $request->user()->name,
                $request->user()->email,
                $request->input('phone'),
                $method
            );

            if (! $result['success']) {
                return back()->withInput()->with('error', $result['message']);
            }

            $payment->update([
                'method' => $method,
                'trx_id' => $result['trx_id'] ?? null,
                'payment_url' => $result['payment_url'] ?? null,
                'status' => ($result['payment_status'] ?? null) === 'paid' ? 'paid' : $payment->status,
                'paid_at' => ($result['payment_status'] ?? null) === 'paid' ? now() : $payment->paid_at,
                'raw_response' => array_merge($payment->raw_response ?? [], [
                    'initiate' => $result['raw'] ?? [],
                ]),
            ]);

            if (($result['payment_status'] ?? null) === 'paid') {
                if ($payment->payable_type === 'appointment') {
                    $payment->getPayable()?->update(['payment_status' => 'paid']);
                }
                app(PaymentSettlementService::class)->settle($payment->fresh());
                $this->notifyPayer($payment->fresh());

                return redirect()->route($payment->getRedirectRoute())->with(
                    'success',
                    'Payment completed successfully. Reference: ' . $result['trx_id']
                );
            }

            if (! empty($result['payment_url'])) {
                return redirect()->away($result['payment_url']);
            }

            return view('payments.waiting', compact('payment'))->with(
                'info',
                $methods[$method] . ' payment request sent. Check your phone and enter your PIN.'
            );
        } catch (\Throwable $e) {
            Log::error('BiasharaPay initiate exception', [
                'payment_id' => $payment->id,
                'method' => $method,
                'error' => $e->getMessage(),
            ]);

            return back()->withInput()->with('error', 'Mobile-money payment could not be started. Please try again.');
        }
    }

    public function result(Request $request)
    {
        $reference = $request->query('reference');
        $trxId     = $request->query('trx_id');
        $status    = $request->query('status', 'unknown');

        $payment = null;
        if ($reference) {
            $payment = Payment::where('reference', $reference)
                ->where('user_id', $request->user()->id)
                ->first();
        } elseif ($trxId) {
            $payment = Payment::where('trx_id', $trxId)
                ->where('user_id', $request->user()->id)
                ->first();
        }

        if ($payment && $payment->status !== 'paid' && in_array(strtolower($status), ['success', 'paid', 'completed'], true)) {
            $verification = app(BiasharaPayService::class)->verify($trxId ?: $payment->trx_id);
            $verifiedStatus = strtolower($verification['payment_status'] ?? '');

            if ($verification['success'] && in_array($verifiedStatus, ['completed', 'paid', 'success'], true)) {
                $payment->update(['status' => 'paid', 'paid_at' => now()]);
                if ($payment->payable_type === 'appointment') {
                    $payment->getPayable()?->update(['payment_status' => 'paid']);
                }
                app(PaymentSettlementService::class)->settle($payment->fresh());
                $this->notifyPayer($payment->fresh());
                $status = 'success';
            } else {
                $status = in_array($verifiedStatus, ['pending', 'failed', 'cancelled'], true) ? $verifiedStatus : 'pending';
            }
        }

        return view('payments.result', compact('payment', 'status', 'trxId', 'reference'));
    }

    public function ipn(Request $request)
    {
        $rawBody   = $request->getContent();
        $signature = $request->header('X-Signature', '') ?: $request->header('X-Biasharapay-Signature', '');

        if (! app(BiasharaPayService::class)->verifyIpnSignature($rawBody, $signature)) {
            Log::warning('BiasharaPay IPN: invalid signature', ['ip' => $request->ip()]);
            return response('Forbidden', 403);
        }

        $payload = $request->json()->all();
        $data = isset($payload['data']) && is_array($payload['data']) ? $payload['data'] : $payload;

        $reference = $data['ref_trx'] ?? $data['reference'] ?? null;
        $trxId     = $data['trx_id'] ?? null;
        $ipnStatus = strtolower($payload['status'] ?? $data['status'] ?? '');

        $payment = null;
        if ($reference) {
            $payment = Payment::where('reference', $reference)->first();
        } elseif ($trxId) {
            $payment = Payment::where('trx_id', $trxId)->first();
        }

        if (! $payment) {
            Log::warning('BiasharaPay IPN: payment not found', ['data' => $data]);
            return response('Not found', 404);
        }

        $newStatus = match ($ipnStatus) {
            'paid', 'success', 'completed' => 'paid',
            'failed', 'error'              => 'failed',
            'cancelled'                    => 'cancelled',
            default                        => $payment->status,
        };

        $payment->update([
            'status'             => $newStatus,
            'provider_reference' => $data['provider_reference'] ?? $payment->provider_reference,
            'method'             => $data['method'] ?? $payment->method,
            'trx_id'             => $data['trx_id'] ?? $payment->trx_id,
            'paid_at'            => $newStatus === 'paid' ? now() : $payment->paid_at,
            'raw_response'       => array_merge($payment->raw_response ?? [], ['ipn' => $data]),
        ]);

        if ($newStatus === 'paid' && $payment->payable_type === 'appointment') {
            $payment->getPayable()?->update(['payment_status' => 'paid']);
        }

        if ($newStatus === 'paid') {
            app(PaymentSettlementService::class)->settle($payment->fresh());
            $this->notifyPayer($payment->fresh());
        }

        Log::info('BiasharaPay IPN processed', ['payment_id' => $payment->id, 'status' => $newStatus]);

        return response('OK', 200);
    }

    public function verify(Request $request, Payment $payment)
    {
        abort_if($payment->user_id !== $request->user()->id, 403);

        if (! $payment->trx_id) {
            return back()->with('error', 'No transaction ID on record. Payment may not have been initiated yet.');
        }

        try {
            $result = app(BiasharaPayService::class)->verify($payment->trx_id);

            if (! $result['success']) {
                return back()->with('error', 'Verification failed. Please try again later.');
            }

            $gatewayStatus = strtolower($result['payment_status'] ?? '');
            $newStatus = match ($gatewayStatus) {
                'paid', 'success', 'completed' => 'paid',
                'failed', 'error'              => 'failed',
                'cancelled'                    => 'cancelled',
                default                        => $payment->status,
            };

            $payment->update([
                'status'  => $newStatus,
                'paid_at' => $newStatus === 'paid' ? now() : $payment->paid_at,
            ]);

            if ($newStatus === 'paid' && $payment->payable_type === 'appointment') {
                $payment->getPayable()?->update(['payment_status' => 'paid']);
            }

            if ($newStatus === 'paid') {
                app(PaymentSettlementService::class)->settle($payment->fresh());
                $this->notifyPayer($payment->fresh());
            }

            $msg  = $newStatus === 'paid' ? 'Payment confirmed!' : 'Payment status: ' . ucfirst($newStatus);
            $type = $newStatus === 'paid' ? 'success' : 'info';

            return back()->with($type, $msg);
        } catch (\Exception $e) {
            Log::error('BiasharaPay verify exception', ['payment_id' => $payment->id, 'error' => $e->getMessage()]);
            return back()->with('error', 'Verification failed. Please try again.');
        }
    }

    private function notifyPayer(Payment $payment): void
    {
        $exists = AppNotification::where('user_id', $payment->user_id)
            ->where('type', 'payment')
            ->where('data->payment_id', $payment->id)
            ->exists();

        if (! $exists) {
            AppNotification::create([
                'user_id' => $payment->user_id,
                'title' => 'Payment confirmed',
                'body' => 'Your payment of TZS ' . number_format((float) $payment->amount) . ' was completed successfully.',
                'type' => 'payment',
                'data' => ['payment_id' => $payment->id],
            ]);
        }
    }
}
