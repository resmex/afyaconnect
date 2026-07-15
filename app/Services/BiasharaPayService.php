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

    /**
     * Initiate a payment. Returns ['success', 'message', 'payment_url', 'trx_id', 'raw'].
     */
    public function initiate(Payment $payment, string $customerName, string $customerEmail, ?string $phone = null): array
    {
        Log::info('BiasharaPay config check', [
            'has_api_key'      => !empty($this->cfg('api_key')),
            'has_merchant_key' => !empty($this->cfg('merchant_key')),
            'environment'      => $this->cfg('environment'),
        ]);

        if (!$this->credentialsPresent()) {
            Log::error('BiasharaPay: missing API credentials — check BIASHARAPAY_API_KEY and BIASHARAPAY_MERCHANT_KEY in .env');
            return [
                'success' => false,
                'message' => 'Payment service is not configured. Please contact support.',
            ];
        }

        $payload = [
            'amount'         => (float) $payment->amount,
            'currency'       => $payment->currency ?? 'TZS',
            'reference'      => $payment->reference,
            'description'    => $payment->getDescription(),
            'customer_name'  => $customerName,
            'customer_email' => $customerEmail,
            'callback_url'   => route('payments.ipn'),
            'success_url'    => route('payments.result', ['reference' => $payment->reference, 'status' => 'success']),
            'cancel_url'     => route('payments.result', ['reference' => $payment->reference, 'status' => 'cancelled']),
        ];

        if ($phone) {
            $payload['customer_phone'] = $this->formatPhone($phone);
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

            $statusField = strtolower((string) ($data['status'] ?? ''));

            if ($response->successful() && in_array($statusField, ['success', 'ok', '200', '1', 'true'], true)) {
                return [
                    'success'     => true,
                    'message'     => 'Payment initiated successfully.',
                    'payment_url' => $data['payment_url'] ?? $data['data']['payment_url'] ?? null,
                    'trx_id'      => $data['trx_id'] ?? $data['data']['trx_id'] ?? null,
                    'raw'         => $data,
                ];
            }

            Log::error('BiasharaPay initiate rejected', [
                'payment_id'  => $payment->id,
                'http_status' => $response->status(),
                'api_message' => $data['message'] ?? null,
            ]);

            return [
                'success' => false,
                'message' => 'Payment could not be started. Please try again or contact support.',
            ];
        } catch (\Exception $e) {
            Log::error('BiasharaPay HTTP exception', [
                'payment_id' => $payment->id,
                'error'      => $e->getMessage(),
            ]);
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
                ->post($this->cfg('verify_url'), ['trx_id' => $trxId]);

            $data = $response->json() ?? [];

            $statusField = strtolower((string) ($data['status'] ?? ''));

            if ($response->successful() && in_array($statusField, ['success', 'ok', '200', '1', 'true'], true)) {
                return [
                    'success'        => true,
                    'message'        => 'Verified.',
                    'payment_status' => $data['payment_status'] ?? $data['data']['payment_status'] ?? 'unknown',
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
