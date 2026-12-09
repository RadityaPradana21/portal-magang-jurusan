@extends('layouts.app')

@section('title', 'Dasbor Mahasiswa')
@section('heading', 'Dasbor Mahasiswa')

@section('content')
    <div class="grid gap-4 sm:grid-cols-3">
        @foreach ($stats as $label => $value)
            <x-card>
                <p class="text-sm text-ink-soft">{{ $label }}</p>
                <p class="mt-1 text-3xl font-semibold text-ink">{{ $value }}</p>
            </x-card>
        @endforeach
        <x-card>
            <p class="text-sm text-ink-soft">CV Anda</p>
            @if ($cv)
                <p class="mt-1 font-semibold text-ink">{{ $cv->original_name }}</p>
                @php
                    $scanLabels = [
                        'clean' => ['Bersih', 'success'],
                        'infected' => ['Ditolak', 'danger'],
                        'error' => ['Belum aman', 'warning'],
                        'pending' => ['Menunggu pemindaian', 'warning'],
                    ];
                    [$scanLabel, $scanTone] = $scanLabels[$cv->scan_status] ?? ['Belum aman', 'warning'];
                @endphp
                <p class="mt-1"><x-badge :tone="$scanTone">{{ $scanLabel }}</x-badge></p>
            @else
                <p class="mt-1 text-ink-soft">Anda belum mengunggah CV.</p>
                <x-button href="{{ route('mahasiswa.profil.edit') }}" variant="secondary">Unggah CV</x-button>
            @endif
        </x-card>
    </div>

    <section class="mt-8">
        <h2 class="mb-4 text-xl font-semibold text-ink">Lamaran terbaru</h2>

        @if ($applications->isEmpty())
            <x-card>
                <p class="text-ink-soft">Belum ada Lamaran.</p>
            </x-card>
        @else
            <x-table :heads="['Lowongan', 'Status']">
                @foreach ($applications as $application)
                    <tr>
                        <td class="px-4 py-3">{{ $application->job->title }}</td>
                        <td class="px-4 py-3"><x-badge>{{ $application->status }}</x-badge></td>
                    </tr>
                @endforeach
            </x-table>
        @endif
    </section>
@endsection
