@extends('layouts.guest')

@section('title', 'Reset password')
@section('heading', 'Reset password')

@section('content')
    <x-card>
        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <x-input name="email" label="Email" type="email" :value="old('email', $email)" required />
            <x-input name="password" label="Password baru" type="password" required />
            <x-input name="password_confirmation" label="Konfirmasi password baru" type="password" required />
            <div class="flex flex-wrap gap-3">
                <x-button type="submit">Simpan password</x-button>
                <x-button href="{{ route('login') }}" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
