<?php

namespace App\Http\Controllers\HR\Concerns;

use Illuminate\Http\Request;

trait SanitizesTextInput
{
    protected function sanitizeTextInput(Request $request, array $fields): void
    {
        $sanitized = [];

        foreach ($fields as $field) {
            $value = $request->input($field);

            if (is_string($value)) {
                $value = preg_replace(
                    '#<(script|style)\b[^>]*>.*?</\1\s*>#is',
                    '',
                    $value,
                ) ?? $value;
                $sanitized[$field] = trim(strip_tags($value));
            }
        }

        $request->merge($sanitized);
    }
}
