@extends('layouts.app')

@section('title', 'Aktivasi 2FA')
@section('heading', 'Aktivasi autentikasi dua faktor')

@section('content')
    <x-card class="max-w-2xl">
        <p class="text-sm text-ink-soft">Pindai QR berikut menggunakan aplikasi authenticator, lalu masukkan kode 6 digit.</p>
        <img class="mt-6 h-48 w-48" src="{{ $qrCode }}" alt="QR autentikasi dua faktor">
        <p class="mt-6 text-sm text-ink-soft">Kode rahasia cadangan:</p>
        <p class="mt-2 font-mono text-sm text-ink">{{ $secret }}</p>

        <form method="POST" action="{{ route('two-factor.confirm') }}" class="mt-6 space-y-4">
            @csrf
            <x-input name="code" label="Kode 6 digit" inputmode="numeric" maxlength="6" required />
            <x-button type="submit">Aktivasi 2FA</x-button>
        </form>
    </x-card>
@endsection
