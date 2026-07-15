<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MedicineStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'                  => ['required', 'string', 'max:100'],
            'description'           => ['nullable', 'string', 'max:500'],
            'category'              => ['nullable', 'string', 'max:100'],
            'unit'                  => ['required', 'string', 'max:20'],
            'price'                 => ['required', 'numeric', 'min:0'],
            'stock'                 => ['required', 'integer', 'min:0'],
            'requires_prescription' => ['boolean'],
        ];
    }
}
