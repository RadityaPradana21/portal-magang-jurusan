@extends('layouts.guest')

@section('title', 'Masuk')
@section('heading', 'Masuk')

@section('content')
    <x-card>
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <x-input name="email" label="Email" type="email" :value="old('email')" required />
            <x-input name="password" label="Password" type="password" required />

            <div class="flex flex-wrap gap-3">
                <x-button type="submit">Masuk</x-button>
                <x-button href="{{ route('password.request') }}" variant="secondary">Lupa password</x-button>
            </div>
        </form>
    </x-card>
@endsection
