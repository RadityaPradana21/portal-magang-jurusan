@extends('layouts.guest')

@section('title', 'Akses ditolak')
@section('heading', 'Akses ditolak')

@section('content')
    <x-card>
        <p class="mb-4 text-ink-soft">Anda tidak memiliki izin untuk mengakses halaman ini.</p>
        <x-button href="{{ route('home') }}">Kembali ke beranda</x-button>
    </x-card>
@endsection
