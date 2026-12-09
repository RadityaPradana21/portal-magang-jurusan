@extends('layouts.app')

@section('title', 'Profil akun')
@section('heading', 'Profil akun')

@section('content')
    <x-card class="max-w-2xl">
        <dl class="grid gap-4">
            <div>
                <dt class="text-sm text-ink-soft">Nama</dt>
                <dd class="text-ink">{{ $user->name }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Email</dt>
                <dd class="text-ink">{{ $user->email }}</dd>
            </div>
        </dl>

        <form method="POST" action="{{ route('profile.password') }}" class="mt-6 space-y-4">
            @csrf
            @method('PUT')
            <x-input name="current_password" label="Password lama" type="password" required />
            <x-input name="password" label="Password baru" type="password" required />
            <x-input name="password_confirmation" label="Konfirmasi password baru" type="password" required />
            <x-button type="submit">Simpan password</x-button>
        </form>
    </x-card>
@endsection
