<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MedicineRequestFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pharmacy_id'        => ['nullable', 'exists:pharmacies,id'],
            'medicine_id'        => ['nullable', 'exists:medicines,id'],
            'medicine_name'      => ['required', 'string', 'max:100'],
            'quantity'           => ['required', 'integer', 'min:1', 'max:1000'],
            'delivery_address'   => ['required', 'string', 'max:255'],
            'delivery_latitude'  => ['nullable', 'numeric', 'between:-90,90'],
            'delivery_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'prescription'       => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'notes'                  => ['nullable', 'string', 'max:1000'],
            'external_provider_name' => ['nullable', 'string', 'max:150'],
            'external_provider_type' => ['nullable', 'string', 'max:50'],
            'external_latitude'      => ['nullable', 'numeric', 'between:-90,90'],
            'external_longitude'     => ['nullable', 'numeric', 'between:-180,180'],
        ];
    }
}
