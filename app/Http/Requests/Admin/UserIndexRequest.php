<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class UserIndexRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'role' => ['nullable', Rule::in(['admin', 'hr', 'mahasiswa'])],
            'status' => ['nullable', Rule::in(['active', 'suspended', 'pending'])],
            'q' => ['nullable', 'string', 'max:190'],
        ];
    }
}
