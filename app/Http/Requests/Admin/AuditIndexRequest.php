<?php

namespace App\Http\Requests\Admin;

class AuditIndexRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
            'action' => ['nullable', 'string', 'max:60'],
            'user_id' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
