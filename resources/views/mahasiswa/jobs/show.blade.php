@extends('layouts.app')

@section('title', 'Detail Lowongan')
@section('heading', 'Detail Lowongan')

@section('content')
    <p class="mb-4 text-sm"><a href="{{ route('mahasiswa.lowongan.index') }}" class="font-semibold text-primary hover:underline">&larr; Kembali ke Lowongan</a></p>

    <x-card title="{{ $job->title }}" class="max-w-3xl">
        <div class="mb-6 flex flex-wrap items-center gap-3">
            <x-badge>{{ ucfirst($job->type) }}</x-badge>
            <span class="text-sm font-semibold text-ink-soft">{{ $job->company->name }}</span>
        </div>
        <dl class="space-y-4">
            <div>
                <dt class="text-sm text-ink-soft">Perusahaan</dt>
                <dd class="font-medium text-ink">{{ $job->company->name }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Jenis</dt>
                <dd><x-badge>{{ ucfirst($job->type) }}</x-badge></dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Lokasi</dt>
                <dd class="text-ink">{{ $job->location ?? 'Tidak ditentukan' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Batas lamaran</dt>
                <dd class="font-medium text-ink">{{ $job->deadline?->format('d/m/Y') ?? 'Tidak ditentukan' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Deskripsi</dt>
                <dd class="whitespace-pre-line leading-7 text-ink">{{ $job->description }}</dd>
            </div>
            @if ($job->requirements)
                <div>
                    <dt class="text-sm text-ink-soft">Persyaratan</dt>
                    <dd class="whitespace-pre-line leading-7 text-ink">{{ $job->requirements }}</dd>
                </div>
            @endif
        </dl>

        <div class="mt-6 flex flex-wrap gap-3">
            @if ($existing)
                <x-alert type="info">Anda sudah melamar Lowongan ini.</x-alert>
            @else
                <x-button href="{{ route('mahasiswa.lowongan.apply.form', $job) }}">Lamar</x-button>
            @endif
            <x-button href="{{ route('mahasiswa.lowongan.index') }}" variant="secondary">Kembali ke Lowongan</x-button>
        </div>
    </x-card>
@endsection
