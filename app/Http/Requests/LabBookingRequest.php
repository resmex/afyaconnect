<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LabBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lab_id'              => ['required', 'exists:labs,id'],
            'lab_test_id'         => ['nullable', 'exists:lab_tests,id'],
            'test_name'           => ['required', 'string', 'max:100'],
            'mode'                => ['required', 'in:visit,home_collection'],
            'scheduled_at'        => ['required', 'date', 'after_or_equal:today'],
            'collection_address'  => ['nullable', 'string', 'max:255', 'required_if:mode,home_collection'],
            'collection_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'collection_longitude'=> ['nullable', 'numeric', 'between:-180,180'],
            'notes'               => ['nullable', 'string', 'max:1000'],
        ];
    }
}
