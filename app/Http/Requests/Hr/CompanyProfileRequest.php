<?php

namespace App\Http\Requests\Hr;

use Illuminate\Foundation\Http\FormRequest;

class CompanyProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'hr'
            && $this->user()?->status === 'active';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:160'],
            'website' => ['nullable', 'url', 'max:190'],
            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
