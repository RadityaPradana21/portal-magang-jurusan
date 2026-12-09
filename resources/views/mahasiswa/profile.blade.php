@extends('layouts.app')

@section('title', 'Profil dan CV')
@section('heading', 'Profil dan CV')

@section('content')
    <x-card title="Profil Mahasiswa" class="max-w-2xl">
        <form method="POST" action="{{ route('mahasiswa.profil.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <x-input name="nim" label="NIM" :value="old('nim', $profile?->nim ?? '')" required />
            <x-input name="phone" label="Telepon" type="tel" :value="old('phone', $profile?->phone ?? '')" required />
            <x-input name="prodi" label="Program studi" :value="old('prodi', $profile?->prodi ?? '')" required />
            <x-input name="angkatan" label="Angkatan" type="number" :value="old('angkatan', $profile?->angkatan ?? '')" required />

            <x-button type="submit">Simpan</x-button>
        </form>
    </x-card>

    <section class="mt-6">
        <x-card title="CV Anda" class="max-w-2xl">
            @if ($cv)
                <p class="text-ink">{{ $cv->original_name }}</p>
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
                @if ($cv->scan_status !== 'clean')
                    <x-alert type="error" class="mt-4">CV ini belum dinyatakan aman dan belum dapat digunakan untuk melamar.</x-alert>
                @endif
            @else
                <p class="mb-4 text-ink-soft">Belum ada CV.</p>
            @endif

            <form method="POST" action="{{ route('mahasiswa.cv.store') }}" enctype="multipart/form-data" class="mt-6 space-y-4">
                @csrf
                <x-input name="cv" label="Berkas CV (PDF)" type="file" accept=".pdf,application/pdf" required />
                <p class="text-sm text-ink-soft">Hanya PDF, maksimal 5 MB. Jangan unggah KTP atau KK.</p>
                <x-button type="submit">Unggah CV</x-button>
            </form>
        </x-card>
    </section>
@endsection
