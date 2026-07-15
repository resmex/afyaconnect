<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SavedAddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'label'             => ['required', 'string', 'max:50'],
            'recipient_name'    => ['nullable', 'string', 'max:100'],
            'recipient_phone'   => ['nullable', 'string', 'regex:/^(\+255|0)[67][0-9]{8}$/'],
            'relationship'      => ['nullable', 'string', 'max:50'],
            'formatted_address' => ['required', 'string', 'max:255'],
            'region'            => ['nullable', 'string', 'max:100'],
            'district'          => ['nullable', 'string', 'max:100'],
            'ward'              => ['nullable', 'string', 'max:100'],
            'street'            => ['nullable', 'string', 'max:100'],
            'landmark'          => ['nullable', 'string', 'max:100'],
            'latitude'          => ['required', 'numeric', 'between:-90,90'],
            'longitude'         => ['required', 'numeric', 'between:-180,180'],
            'medical_notes'     => ['nullable', 'string', 'max:1000'],
        ];
    }
}
