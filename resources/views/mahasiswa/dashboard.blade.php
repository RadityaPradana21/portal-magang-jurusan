@extends('layouts.app')

@section('title', 'Dasbor Mahasiswa')
@section('heading', 'Dasbor Mahasiswa')

@section('content')
    <p class="mb-6 max-w-3xl text-sm leading-6 text-ink-soft">Pantau aktivitas Lamaran dan kelengkapan profil Anda di WONG MAJU.</p>

    <div class="grid gap-4 sm:grid-cols-3">
        @foreach ($stats as $label => $value)
            <x-card class="relative overflow-hidden">
                <p class="text-sm font-medium text-ink-soft">{{ $label }}</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-primary-dark">{{ $value }}</p>
            </x-card>
        @endforeach
        <x-card class="relative overflow-hidden">
            <p class="text-sm font-medium text-ink-soft">CV Anda</p>
            @if ($cv)
                <p class="mt-2 truncate font-semibold text-ink" title="{{ $cv->original_name }}">{{ $cv->original_name }}</p>
                @php
                    $scanLabels = [
                        'clean' => ['Bersih', 'success'],
                        'infected' => ['Ditolak', 'danger'],
                        'error' => ['Belum aman', 'warning'],
                        'pending' => ['Menunggu pemindaian', 'warning'],
                    ];
                    [$scanLabel, $scanTone] = $scanLabels[$cv->scan_status] ?? ['Belum aman', 'warning'];
                @endphp
                <p class="mt-3"><x-badge :tone="$scanTone">{{ $scanLabel }}</x-badge></p>
            @else
                <p class="mt-2 text-sm text-ink-soft">Anda belum mengunggah CV.</p>
                <x-button href="{{ route('mahasiswa.profil.edit') }}" variant="secondary" class="mt-4">Unggah CV</x-button>
            @endif
        </x-card>
    </div>

    <section class="mt-8">
        <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-ink">Lamaran terbaru</h2>
                <p class="mt-1 text-sm text-ink-soft">Status dari Lamaran yang terakhir Anda kirim.</p>
            </div>
            <x-button href="{{ route('mahasiswa.lamaran.index') }}" variant="secondary">Semua Lamaran</x-button>
        </div>

        @if ($applications->isEmpty())
            <x-card class="text-center">
                <p class="font-semibold text-ink">Belum ada Lamaran</p>
                <p class="mt-1 text-sm text-ink-soft">Cari peluang yang sesuai untuk memulai perjalanan profesional Anda.</p>
                <x-button href="{{ route('mahasiswa.lowongan.index') }}" class="mt-4">Cari Lowongan</x-button>
            </x-card>
        @else
            <x-table :heads="['Lowongan', 'Status']" class="[&_tr:hover]:bg-muted/50">
                @foreach ($applications as $application)
                    <tr>
                        <td class="font-semibold">{{ $application->job->title }}</td>
                        <td><x-badge>{{ ucfirst($application->status) }}</x-badge></td>
                    </tr>
                @endforeach
            </x-table>
        @endif
    </section>
@endsection
