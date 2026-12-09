@extends('layouts.guest')

@section('title', 'Lupa password')
@section('heading', 'Lupa password')

@section('content')
    <x-card>
        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf
            <x-input name="email" label="Email" type="email" :value="old('email')" required />
            <div class="flex flex-wrap gap-3">
                <x-button type="submit">Kirim tautan</x-button>
                <x-button href="{{ route('login') }}" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
