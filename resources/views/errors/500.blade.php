@extends('layouts.guest')

@section('title', 'Terjadi gangguan')
@section('heading', 'Terjadi gangguan')

@section('content')
    <x-card>
        <p class="mb-4 text-ink-soft">Layanan sedang mengalami gangguan. Silakan coba kembali nanti.</p>
        <x-button href="{{ route('home') }}">Kembali ke beranda</x-button>
    </x-card>
@endsection
