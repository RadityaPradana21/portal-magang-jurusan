<?php

namespace App\Http\Requests\Admin;

class RejectCompanyRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'reason' => ['required', 'string', 'max:255'],
        ];
    }
}
