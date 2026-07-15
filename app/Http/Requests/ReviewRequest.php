<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reviewable_type' => ['required', 'in:facility,doctor'],
            'reviewable_id'   => ['required', 'integer', 'min:1'],
            'rating'          => ['required', 'integer', 'between:1,5'],
            'comment'         => ['nullable', 'string', 'max:1000'],
        ];
    }
}
