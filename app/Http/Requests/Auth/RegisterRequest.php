<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->input('email'))),
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'role' => ['required', 'string', 'in:mahasiswa,hr'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:190', 'unique:users,email'],
            'company_name' => ['nullable', 'required_if:role,hr', 'string', 'max:160'],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(12)->mixedCase()->numbers(),
            ],
            'consent' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'role.required' => 'Pilih peran pendaftaran Anda.',
            'role.in' => 'Peran pendaftaran tidak valid.',
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama tidak boleh lebih dari 120 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'email.max' => 'Email tidak boleh lebih dari 190 karakter.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'company_name.required_if' => 'Nama Perusahaan wajib diisi untuk HR/Mitra.',
            'company_name.max' => 'Nama Perusahaan tidak boleh lebih dari 160 karakter.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'consent.accepted' => 'Persetujuan pengolahan data wajib diberikan.',
        ];
    }
}
