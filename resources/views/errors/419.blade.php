@extends('layouts.guest')

@section('title', 'Sesi kedaluwarsa')
@section('heading', 'Sesi kedaluwarsa')

@section('content')
    <x-card>
        <p class="mb-4 text-ink-soft">Sesi Anda telah berakhir. Silakan kembali dan coba lagi.</p>
        <x-button href="{{ route('home') }}">Kembali ke beranda</x-button>
    </x-card>
@endsection
