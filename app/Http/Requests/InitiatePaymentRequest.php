<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InitiatePaymentRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'card_number' => preg_replace('/\D/', '', (string) $this->input('card_number')),
            'card_expiry' => trim((string) $this->input('card_expiry')),
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'method' => ['required', 'in:airtel_money,mixx_by_yas,mpesa,halopesa,bank'],
            'phone'  => ['required_unless:method,bank', 'nullable', 'string', 'regex:/^(\+?255|0)[67]\d{8}$/'],
            'cardholder_name' => ['required_if:method,bank', 'nullable', 'string', 'min:3', 'max:100'],
            'card_number' => ['required_if:method,bank', 'nullable', 'digits_between:13,19', function ($attribute, $value, $fail) {
                if ($value && ! $this->passesLuhn($value)) $fail('Enter a valid card number.');
            }],
            'card_expiry' => ['required_if:method,bank', 'nullable', 'regex:/^(0[1-9]|1[0-2])\/(\d{2})$/', function ($attribute, $value, $fail) {
                if (! $value || ! preg_match('/^(\d{2})\/(\d{2})$/', $value, $parts)) return;
                $expires = now()->setYear(2000 + (int) $parts[2])->setMonth((int) $parts[1])->endOfMonth();
                if ($expires->isPast()) $fail('The card has expired.');
            }],
            'card_cvv' => ['required_if:method,bank', 'nullable', 'digits_between:3,4'],
        ];
    }

    public function messages(): array
    {
        return [
            'method.required' => 'Choose a payment method.',
            'phone.regex' => 'Enter a valid Tanzanian phone number (e.g. 0712345678 or 255712345678).',
            'phone.required_unless' => 'Enter the mobile-money phone number.',
            'card_expiry.regex' => 'Enter the expiry date as MM/YY.',
        ];
    }

    private function passesLuhn(string $number): bool
    {
        $sum = 0; $alternate = false;
        for ($i = strlen($number) - 1; $i >= 0; $i--) {
            $digit = (int) $number[$i];
            if ($alternate && ($digit *= 2) > 9) $digit -= 9;
            $sum += $digit; $alternate = ! $alternate;
        }
        return $sum % 10 === 0;
    }
}
