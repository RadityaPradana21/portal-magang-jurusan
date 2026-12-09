@extends('layouts.guest')

@section('title', 'Terlalu banyak permintaan')
@section('heading', 'Terlalu banyak permintaan')

@section('content')
    <x-card>
        <p class="mb-4 text-ink-soft">Anda mengirim terlalu banyak permintaan. Silakan coba kembali beberapa saat lagi.</p>
        <x-button href="{{ route('home') }}">Kembali ke beranda</x-button>
    </x-card>
@endsection
