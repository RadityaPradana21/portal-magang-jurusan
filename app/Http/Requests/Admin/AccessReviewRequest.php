<?php

namespace App\Http\Requests\Admin;

class AccessReviewRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'month' => ['required', 'date_format:Y-m'],
        ];
    }
}
