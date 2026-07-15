<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequestFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'service_type'      => ['required', 'in:nurse,doctor,therapist,physiotherapist,lab_sample_collection,medicine_delivery,emergency_support'],
            'request_for'       => ['required', 'in:self,other'],
            'client_name'       => ['required', 'string', 'max:100'],
            'client_phone'      => ['nullable', 'string', 'regex:/^(\+255|0)[67][0-9]{8}$/'],
            'relationship'      => ['nullable', 'string', 'max:50'],
            'service_address'   => ['required', 'string', 'max:255'],
            'service_latitude'  => ['required', 'numeric', 'between:-90,90'],
            'service_longitude' => ['required', 'numeric', 'between:-180,180'],
            'preferred_date'    => ['nullable', 'date', 'after_or_equal:today'],
            'preferred_time'    => ['nullable', 'date_format:H:i'],
            'notes'             => ['nullable', 'string', 'max:1000'],
        ];
    }
}
