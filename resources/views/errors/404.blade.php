@extends('layouts.guest')

@section('title', 'Halaman tidak ditemukan')
@section('heading', 'Halaman tidak ditemukan')

@section('content')
    <x-card>
        <p class="mb-4 text-ink-soft">Halaman yang Anda cari tidak tersedia atau telah dipindahkan.</p>
        <x-button href="{{ route('home') }}">Kembali ke beranda</x-button>
    </x-card>
@endsection
