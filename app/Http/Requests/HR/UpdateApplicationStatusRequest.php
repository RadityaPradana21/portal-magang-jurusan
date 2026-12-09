<?php

namespace App\Http\Requests\HR;

use Illuminate\Foundation\Http\FormRequest;

class UpdateApplicationStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'in:submitted,reviewed,shortlisted,interview,accepted,rejected',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status Lamaran wajib dipilih.',
            'status.in' => 'Status Lamaran tidak valid.',
        ];
    }
}
