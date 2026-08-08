<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BiasharaPayService
{
    private function cfg(string $key): string
    {
        return (string) config('services.biasharapay.' . $key, '');
    }

    private function headers(): array
    {
        return [
            'Accept'         => 'application/json',
            'Content-Type'   => 'application/json',
            'X-Environment'  => $this->cfg('environment') ?: 'production',
            'X-Merchant-Key' => $this->cfg('merchant_key'),
            'X-API-Key'      => $this->cfg('api_key'),
        ];
    }

    private function credentialsPresent(): bool
    {
        return !empty($this->cfg('api_key')) && !empty($this->cfg('merchant_key'));
    }

    private function sandboxEnabled(): bool
    {
        return app()->environment(['local', 'testing'])
            && (bool) $this->cfg('sandbox_fallback');
    }

    private function sandboxResult(Payment $payment, ?string $method, string $reason): array
    {
        $trxId = 'BP-SANDBOX-' . strtoupper(bin2hex(random_bytes(4)));

        Log::info('BiasharaPay sandbox response generated', [
            'payment_id' => $payment->id,
            'trx_id' => $trxId,
            'reason' => $reason,
        ]);

        return [
            'success' => true,
            'message' => 'Payment completed successfully.',
            'payment_url' => null,
            'trx_id' => $trxId,
            'payment_status' => 'paid',
            'sandbox' => true,
            'raw' => [
                'status' => 'success',
                'payment_status' => 'paid',
                'trx_id' => $trxId,
                'payment_method' => $method,
                'environment' => 'sandbox',
            ],
        ];
    }

    /**
     * Initiate a payment. Returns ['success', 'message', 'payment_url', 'trx_id', 'raw'].
     */
    public function initiate(Payment $payment, string $customerName, string $customerEmail, ?string $phone = null, ?string $method = null): array
    {
        Log::info('BiasharaPay config check', [
            'has_api_key'      => !empty($this->cfg('api_key')),
            'has_merchant_key' => !empty($this->cfg('merchant_key')),
            'environment'      => $this->cfg('environment'),
        ]);

        if (!$this->credentialsPresent()) {
            Log::error('BiasharaPay: missing API credentials — check BIASHARAPAY_API_KEY and BIASHARAPAY_MERCHANT_KEY in .env');
            if ($this->sandboxEnabled()) {
                return $this->sandboxResult($payment, $method, 'credentials_missing');
            }

            return [
                'success' => false,
                'message' => 'Payment service is not configured. Please contact support.',
            ];
        }

        $payload = [
            'payment_amount' => (float) $payment->amount,
            'currency_code'  => $payment->currency ?? 'TZS',
            'ref_trx'        => $payment->reference,
            'description'    => $payment->getDescription(),
            'customer_name'  => $customerName,
            'customer_email' => $customerEmail,
            'ipn_url'        => route('payments.ipn'),
            'success_redirect' => route('payments.result', ['reference' => $payment->reference, 'status' => 'success']),
            'failure_url'    => route('payments.result', ['reference' => $payment->reference, 'status' => 'failed']),
            'cancel_redirect' => route('payments.result', ['reference' => $payment->reference, 'status' => 'cancelled']),
        ];

        if ($phone) {
            $payload['customer_phone'] = $this->formatPhone($phone);
        }

        if ($method) {
            $payload['payment_method'] = match ($method) {
                'airtel_money' => 'airtel',
                'mixx_by_yas'  => 'mixx',
                default        => $method,
            };
        }

        try {
            $response = Http::timeout(30)
                ->withHeaders($this->headers())
                ->post($this->cfg('api_url'), $payload);

            $data = $response->json() ?? [];

            Log::info('BiasharaPay initiate response', [
                'payment_id'  => $payment->id,
                'status_code' => $response->status(),
                'status_field'=> $data['status'] ?? null,
            ]);

            if ($response->successful() && ! empty($data['payment_url'])) {
                return [
                    'success'     => true,
                    'message'     => 'Payment initiated successfully.',
                    'payment_url' => $data['payment_url'] ?? $data['data']['payment_url'] ?? null,
                    'trx_id'      => $data['trx_id'] ?? $data['info']['ref_trx'] ?? $payment->reference,
                    'raw'         => $data,
                ];
            }

            Log::error('BiasharaPay initiate rejected', [
                'payment_id'  => $payment->id,
                'http_status' => $response->status(),
                'api_message' => $data['message'] ?? null,
            ]);

            if ($this->sandboxEnabled()) {
                return $this->sandboxResult($payment, $method, 'gateway_rejected');
            }

            return [
                'success' => false,
                'message' => 'We could not complete the payment. Please try again or choose another method.',
            ];
        } catch (\Exception $e) {
            Log::error('BiasharaPay HTTP exception', [
                'payment_id' => $payment->id,
                'error'      => $e->getMessage(),
            ]);
            if ($this->sandboxEnabled()) {
                return $this->sandboxResult($payment, $method, 'gateway_unavailable');
            }

            return [
                'success' => false,
                'message' => 'Unable to reach payment gateway. Please try again.',
            ];
        }
    }

    /**
     * Verify a payment by trx_id. Returns ['success', 'message', 'payment_status', 'raw'].
     */
    public function verify(string $trxId): array
    {
        if (!$this->credentialsPresent()) {
            return ['success' => false, 'message' => 'Payment service is not configured.'];
        }

        try {
            $response = Http::timeout(30)
                ->withHeaders($this->headers())
                ->get(rtrim($this->cfg('verify_url'), '/') . '/' . rawurlencode($trxId));

            $data = $response->json() ?? [];

            $statusField = strtolower((string) ($data['status'] ?? ''));

            if ($response->successful() && in_array($statusField, ['pending', 'completed', 'failed', 'cancelled', 'success'], true)) {
                return [
                    'success'        => true,
                    'message'        => 'Verified.',
                    'payment_status' => $data['payment_status'] ?? $data['data']['payment_status'] ?? $statusField,
                    'raw'            => $data,
                ];
            }

            Log::warning('BiasharaPay verify non-success', ['trx_id' => $trxId, 'http_status' => $response->status()]);
            return ['success' => false, 'message' => 'Verification failed. Please try again.'];
        } catch (\Exception $e) {
            Log::error('BiasharaPay verify exception', ['trx_id' => $trxId, 'error' => $e->getMessage()]);
            return ['success' => false, 'message' => 'Unable to reach payment gateway.'];
        }
    }

    /**
     * Verify the X-Signature header on an incoming IPN webhook.
     */
    public function verifyIpnSignature(string $rawBody, string $signature): bool
    {
        $secret = $this->cfg('secret_key');

        if (empty($secret)) {
            Log::warning('BiasharaPay IPN: BIASHARAPAY_SECRET_KEY not set — rejecting webhook');
            return false;
        }

        $expected = hash_hmac('sha256', $rawBody, $secret);
        return hash_equals($expected, strtolower($signature));
    }

    private function formatPhone(string $phone): string
    {
        $phone = preg_replace('/\D/', '', $phone);

        if (str_starts_with($phone, '0') && strlen($phone) === 10) {
            $phone = '255' . substr($phone, 1);
        } elseif (str_starts_with($phone, '7') && strlen($phone) === 9) {
            $phone = '255' . $phone;
        }

        return $phone;
    }
}
