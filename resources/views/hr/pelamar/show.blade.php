@extends('layouts.app')

@section('title', 'Detail Pelamar')
@section('heading', 'Detail Pelamar')

@section('content')
    <p class="mb-4 text-sm">
        <a href="{{ route('hr.lowongan.pelamar.index', $applicationDetails['job_id']) }}" class="text-primary hover:underline">&larr; Kembali ke daftar Pelamar</a>
    </p>

    <x-card :title="$applicationDetails['job_title']" class="max-w-2xl">
        <dl class="space-y-4">
            <div>
                <dt class="text-sm text-ink-soft">Nama Pelamar</dt>
                <dd class="text-ink">{{ $applicationDetails['student_name'] }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Status Lamaran</dt>
                <dd><x-badge>{{ $applicationDetails['status'] }}</x-badge></dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">NIM</dt>
                <dd class="text-ink">{{ $applicationDetails['nim'] }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Telepon</dt>
                <dd class="text-ink">{{ $applicationDetails['phone'] }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Program Studi</dt>
                <dd class="text-ink">{{ $applicationDetails['prodi'] }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Angkatan</dt>
                <dd class="text-ink">{{ $applicationDetails['angkatan'] }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Catatan Lamaran</dt>
                <dd class="whitespace-pre-line text-ink">{{ $applicationDetails['cover_note'] }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Tanggal Melamar</dt>
                <dd class="text-ink">{{ $applicationDetails['created_at'] }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-wrap gap-3">
            @if ($canDownloadCv)
                <x-button href="{{ route('hr.pelamar.cv', $applicationDetails['id']) }}" variant="secondary">Unduh CV</x-button>
            @else
                <p class="text-sm text-ink-soft">CV belum tersedia untuk diunduh.</p>
            @endif
        </div>

        @if ($statusOptions !== [])
            <form method="POST" action="{{ route('hr.pelamar.status', $applicationDetails['id']) }}" class="mt-6 space-y-4">
                @csrf
                @method('PATCH')
                <x-select
                    name="status"
                    label="Status Lamaran berikutnya"
                    :options="$statusOptions"
                    :selected="old('status', array_key_first($statusOptions))"
                    required
                />
                <x-button type="submit">Ubah Status</x-button>
            </form>
        @endif
    </x-card>
@endsection
