@extends('layouts.app')

@section('title', 'Detail Lowongan')
@section('heading', 'Detail Lowongan')

@section('content')
    <p class="mb-4 text-sm"><a href="{{ route('mahasiswa.lowongan.index') }}" class="text-primary hover:underline">&larr; Kembali ke Lowongan</a></p>

    <x-card title="{{ $job->title }}" class="max-w-2xl">
        <dl class="space-y-4">
            <div>
                <dt class="text-sm text-ink-soft">Perusahaan</dt>
                <dd class="text-ink">{{ $job->company->name }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Jenis</dt>
                <dd class="text-ink">{{ ucfirst($job->type) }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Lokasi</dt>
                <dd class="text-ink">{{ $job->location ?? 'Tidak ditentukan' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Batas lamaran</dt>
                <dd class="text-ink">{{ $job->deadline?->format('d/m/Y') ?? 'Tidak ditentukan' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Deskripsi</dt>
                <dd class="whitespace-pre-line text-ink">{{ $job->description }}</dd>
            </div>
            @if ($job->requirements)
                <div>
                    <dt class="text-sm text-ink-soft">Persyaratan</dt>
                    <dd class="whitespace-pre-line text-ink">{{ $job->requirements }}</dd>
                </div>
            @endif
        </dl>

        <div class="mt-6 flex flex-wrap gap-3">
            @if ($existing)
                <x-alert type="info">Anda sudah melamar Lowongan ini.</x-alert>
            @else
                <x-button href="{{ route('mahasiswa.lowongan.apply.form', $job) }}">Lamar</x-button>
            @endif
            <x-button href="{{ route('mahasiswa.lowongan.index') }}" variant="secondary">Kembali</x-button>
        </div>
    </x-card>
@endsection
