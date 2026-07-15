<?php

namespace App\Http\Controllers;

use App\Http\Requests\InitiatePaymentRequest;
use App\Models\Payment;
use App\Services\BiasharaPayService;
use Illuminate\Http\Request;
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

        $user  = $request->user();
        $phone = $request->input('phone');

        try {
            $result = app(BiasharaPayService::class)->initiate(
                $payment,
                $user->name,
                $user->email,
                $phone
            );

            if (! $result['success']) {
                return back()->with('error', $result['message']);
            }

            $payment->update([
                'trx_id'      => $result['trx_id'] ?? null,
                'payment_url' => $result['payment_url'] ?? null,
                'raw_response' => array_merge(
                    $payment->raw_response ?? [],
                    ['initiate' => $result['raw'] ?? []]
                ),
            ]);

            if (! empty($result['payment_url'])) {
                return redirect()->away($result['payment_url']);
            }

            // STK push initiated — no redirect URL
            return view('payments.waiting', compact('payment'))
                ->with('info', 'STK push sent. Check your phone and enter your PIN to complete payment.');
        } catch (\Exception $e) {
            Log::error('BiasharaPay initiate exception', [
                'payment_id' => $payment->id,
                'error'      => $e->getMessage(),
            ]);
            return back()->with('error', 'Payment initiation failed. Please try again.');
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

        $data = $request->json()->all();

        $reference = $data['reference'] ?? null;
        $trxId     = $data['trx_id'] ?? null;
        $ipnStatus = strtolower($data['status'] ?? '');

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

            $msg  = $newStatus === 'paid' ? 'Payment confirmed!' : 'Payment status: ' . ucfirst($newStatus);
            $type = $newStatus === 'paid' ? 'success' : 'info';

            return back()->with($type, $msg);
        } catch (\Exception $e) {
            Log::error('BiasharaPay verify exception', ['payment_id' => $payment->id, 'error' => $e->getMessage()]);
            return back()->with('error', 'Verification failed. Please try again.');
        }
    }
}
