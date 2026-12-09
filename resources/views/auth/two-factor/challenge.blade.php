@extends('layouts.guest')

@section('title', 'Tantangan 2FA')
@section('heading', 'Autentikasi dua faktor')

@section('content')
    <x-card>
        <form method="POST" action="{{ route('two-factor.verify') }}" class="space-y-4">
            @csrf
            <x-input name="code" label="Kode 6 digit" inputmode="numeric" maxlength="6" required />
            <x-button type="submit">Verifikasi</x-button>
        </form>
    </x-card>
@endsection
