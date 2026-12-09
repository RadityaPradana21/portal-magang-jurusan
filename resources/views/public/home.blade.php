@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="rounded-lg border border-line bg-surface px-6 py-12 text-center shadow-sm">
        <h1 class="text-3xl font-semibold text-ink">Lowongan magang dan kerja untuk mahasiswa Sistem Informasi dan Ilmu Komputer</h1>
        <p class="mx-auto mt-4 max-w-2xl text-ink-soft">
            Mitra yang sudah diverifikasi prodi memasang lowongan di sini. Mahasiswa melamar dengan satu CV, dan memantau status lamarannya.
        </p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <x-button href="{{ route('lowongan.index') }}">Lihat lowongan</x-button>
            @if (\Illuminate\Support\Facades\Route::has('register'))
                <x-button href="{{ route('register') }}" variant="secondary">Daftar</x-button>
            @endif
        </div>
    </section>

    <section class="mt-8 grid gap-4 sm:grid-cols-2">
        <x-card>
            <p class="text-sm text-ink-soft">Lowongan terbuka</p>
            <p class="mt-1 text-3xl font-semibold text-ink">{{ $stats['lowongan'] }}</p>
        </x-card>
        <x-card>
            <p class="text-sm text-ink-soft">Mitra terverifikasi</p>
            <p class="mt-1 text-3xl font-semibold text-ink">{{ $stats['mitra'] }}</p>
        </x-card>
    </section>

    <section class="mt-8">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xl font-semibold text-ink">Lowongan terbaru</h2>
            <a href="{{ route('lowongan.index') }}" class="text-sm text-primary hover:underline">Lihat semua</a>
        </div>

        @if (! $ready || $latest->isEmpty())
            <x-card>
                <p class="text-ink-soft">Belum ada lowongan yang ditampilkan. Silakan kembali beberapa saat lagi.</p>
            </x-card>
        @else
            <div class="grid gap-4">
                @foreach ($latest as $job)
                    @include('public.partials.job-card', ['job' => $job])
                @endforeach
            </div>
        @endif
    </section>
@endsection
