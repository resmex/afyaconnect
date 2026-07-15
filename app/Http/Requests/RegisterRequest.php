<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'role'       => ['required', 'in:patient,doctor,nurse,therapist,hospital_admin,lab_admin,pharmacy_admin,system_admin'],
            'first_name' => ['required', 'string', 'min:2', 'max:50'],
            'last_name'  => ['required', 'string', 'min:2', 'max:50'],
            'email'      => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'phone'      => ['required', 'string', 'regex:/^(\+255|0)[67][0-9]{8}$/', 'unique:users,phone'],
            'password'   => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
            'terms'      => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'role.required'      => 'Please select your account type.',
            'role.in'            => 'The selected account type is invalid.',
            'first_name.min'     => 'First name must be at least 2 characters.',
            'last_name.min'      => 'Last name must be at least 2 characters.',
            'email.unique'       => 'An account with this email already exists.',
            'phone.regex'        => 'Phone must be a valid Tanzanian number (e.g. +255712345678 or 0712345678).',
            'phone.unique'       => 'An account with this phone number already exists.',
            'password.min'       => 'Password must be at least 8 characters.',
            'password.mixed'     => 'Password must contain at least one uppercase and one lowercase letter.',
            'password.numbers'   => 'Password must contain at least one number.',
            'password.symbols'   => 'Password must contain at least one special character (e.g. @, #, !).',
            'password.confirmed' => 'The passwords do not match.',
            'terms.accepted'     => 'You must accept the terms and conditions to register.',
        ];
    }
}
