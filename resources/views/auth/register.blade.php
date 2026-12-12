@extends('layouts.guest')

@section('title', 'Daftar')
@section('heading', 'Mulai langkah Anda')

@section('content')
    <x-card class="border-0 shadow-lg shadow-primary-dark/5 sm:p-8">
        <p class="mb-6 text-sm leading-6 text-ink-soft">Buat akun Mahasiswa untuk menemukan peluang magang dan membangun pengalaman profesional.</p>
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <x-input name="name" label="Nama lengkap" :value="old('name')" autocomplete="name" required />
            <x-input name="email" label="Email" type="email" :value="old('email')" autocomplete="email" required />
            <x-input name="password" label="Kata sandi" type="password" autocomplete="new-password" required />
            <x-input name="password_confirmation" label="Konfirmasi kata sandi" type="password" autocomplete="new-password" required />
            <x-input
                name="consent"
                label="Saya menyetujui pengolahan data dan berbagi CV dengan Mitra sesuai ketentuan portal."
                type="checkbox"
                value="1"
                required
                :checked="old('consent')"
            />

            <x-button type="submit" class="w-full">Buat akun Mahasiswa</x-button>
        </form>

        <p class="mt-6 border-t border-line pt-5 text-center text-sm text-ink-soft">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-semibold text-primary hover:underline">Masuk</a>
        </p>
    </x-card>
@endsection
