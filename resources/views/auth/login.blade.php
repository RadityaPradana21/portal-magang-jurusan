@extends('layouts.guest')

@section('title', 'Masuk')
@section('heading', 'Selamat datang kembali')

@section('content')
    <x-card class="border-0 shadow-lg shadow-primary-dark/5 sm:p-8">
        <p class="mb-6 text-sm leading-6 text-ink-soft">Masuk ke WONG MAJU untuk melanjutkan perjalanan Anda menemukan peluang magang.</p>
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <x-input name="email" label="Email" type="email" :value="old('email')" autocomplete="username" required />
            <x-input name="password" label="Kata sandi" type="password" autocomplete="current-password" required />

            <x-button type="submit" class="w-full">Masuk ke akun</x-button>
        </form>

        <p class="mt-6 border-t border-line pt-5 text-center text-sm text-ink-soft">
            Belum memiliki akun?
            <a href="{{ route('register') }}" class="font-semibold text-primary hover:underline">Daftar sebagai Mahasiswa</a>
        </p>
    </x-card>
@endsection
