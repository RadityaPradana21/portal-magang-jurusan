<?php

namespace App\Http\Requests\Hr;

use Illuminate\Foundation\Http\FormRequest;

class JobPostingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'hr'
            && $this->user()?->status === 'active';
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:160'],
            'type' => ['required', 'in:magang,kerja'],
            'location' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'deadline' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul Lowongan wajib diisi.',
            'title.string' => 'Judul Lowongan harus berupa teks.',
            'title.max' => 'Judul Lowongan maksimal 160 karakter. Kurangi jumlah karakter sebelum menyimpan.',
        ];
    }
}
