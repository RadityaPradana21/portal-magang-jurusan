<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class CompanyIndexRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'status' => ['nullable', Rule::in(['pending', 'verified', 'rejected'])],
            'q' => ['nullable', 'string', 'max:160'],
        ];
    }
}
