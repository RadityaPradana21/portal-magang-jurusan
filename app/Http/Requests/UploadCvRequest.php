<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadCvRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'mahasiswa';
    }

    public function rules(): array
    {
        return [
            'cv' => [
                'required',
                'file',
                'max:5120',
                'mimetypes:application/pdf',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'cv.required' => 'Berkas CV wajib dipilih.',
            'cv.file' => 'Berkas CV tidak valid.',
            'cv.max' => 'Ukuran CV melebihi 5 MB.',
            'cv.mimetypes' => 'Hanya PDF yang diizinkan.',
        ];
    }
}
