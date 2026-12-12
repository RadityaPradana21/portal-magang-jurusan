<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class JobIndexRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'status' => ['nullable', Rule::in(['draft', 'pending_review', 'published', 'rejected', 'closed'])],
            'q' => ['nullable', 'string', 'max:160'],
        ];
    }
}
