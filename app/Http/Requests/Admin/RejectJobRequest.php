<?php

namespace App\Http\Requests\Admin;

class RejectJobRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'reason' => ['required', 'string', 'max:255'],
        ];
    }
}
