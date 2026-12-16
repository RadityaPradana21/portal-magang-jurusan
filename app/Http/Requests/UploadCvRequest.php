<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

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
                'bail',
                'required',
                'file',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value instanceof UploadedFile && $value->getSize() === 0) {
                        $fail('Berkas CV kosong atau tidak valid.');
                    }
                },
                'max:5120',
                'extensions:pdf',
                'mimes:pdf',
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
            'cv.extensions' => 'Hanya berkas berekstensi PDF yang diizinkan.',
            'cv.mimes' => 'Hanya berkas PDF yang diizinkan.',
            'cv.mimetypes' => 'Hanya PDF yang diizinkan.',
        ];
    }
}
