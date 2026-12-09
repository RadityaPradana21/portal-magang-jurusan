@extends('layouts.app')

@section('title', $job->title)

@section('content')
    @php
        $router = \Illuminate\Support\Facades\Route::class;
        $user = auth()->user();
        $deadline = $job->deadline
            ? \Illuminate\Support\Carbon::parse($job->deadline)->locale('id')->translatedFormat('d F Y')
            : null;
    @endphp

    <p class="mb-4 text-sm"><a href="{{ route('lowongan.index') }}" class="text-primary hover:underline">&larr; Semua lowongan</a></p>

    <x-card>
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold text-ink">{{ $job->title }}</h1>
                <p class="mt-1 text-ink-soft">
                    {{ $job->company_name }}@if ($job->location) &middot; {{ $job->location }}@endif
                </p>
            </div>
            <x-badge :tone="$job->type === 'magang' ? 'success' : 'neutral'">{{ ucfirst($job->type) }}</x-badge>
        </div>

        @if ($deadline)
            <p class="mt-3 text-sm text-ink-soft">Batas pendaftaran: {{ $deadline }}</p>
        @endif

        <h2 class="mt-6 text-lg font-semibold text-ink">Deskripsi</h2>
        {{-- Teks dari mitra ditampilkan sebagai teks biasa ({{ }} = di-escape); whitespace-pre-line menjaga baris baru. --}}
        <div class="mt-2 whitespace-pre-line text-ink">{{ $job->description }}</div>

        @if ($job->requirements)
            <h2 class="mt-6 text-lg font-semibold text-ink">Persyaratan</h2>
            <div class="mt-2 whitespace-pre-line text-ink">{{ $job->requirements }}</div>
        @endif

        @if ($job->company_website)
            <p class="mt-6 text-sm text-ink-soft">Situs perusahaan: {{ $job->company_website }}</p>
        @endif

        <div class="mt-8">
            @guest
                @if ($router::has('login'))
                    <x-button href="{{ route('login') }}">Masuk untuk melamar</x-button>
                @endif
            @else
                @if ($user->role === 'mahasiswa' && $router::has('mahasiswa.lowongan.show'))
                    <x-button href="{{ route('mahasiswa.lowongan.show', $job->id) }}">Lamar lowongan ini</x-button>
                @elseif ($user->role !== 'mahasiswa')
                    <p class="text-sm text-ink-soft">Hanya akun mahasiswa yang dapat melamar.</p>
                @endif
            @endguest
        </div>
    </x-card>
@endsection
