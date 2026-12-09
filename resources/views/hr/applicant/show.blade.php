@extends('layouts.app')

@section('title', 'Detail Pelamar')
@section('heading', 'Detail Pelamar')

@section('content')
    <p class="mb-4 text-sm">
        <a href="{{ route('hr.lowongan.lamaran.index', $lamaran->job) }}" class="text-primary hover:underline">&larr; Kembali</a>
    </p>

    <x-card title="Data Pelamar" class="max-w-2xl">
        <dl class="space-y-4">
            <div>
                <dt class="text-sm text-ink-soft">Nama</dt>
                <dd class="text-ink">{{ $lamaran->user->name }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">NIM</dt>
                <dd class="text-ink">{{ $showIdentity ? ($lamaran->user->studentProfile->nim ?? '-') : '••••' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Telepon</dt>
                <dd class="text-ink">{{ $showIdentity ? ($lamaran->user->studentProfile->phone ?? '-') : '••••' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Status</dt>
                <dd><x-badge tone="warning">{{ $lamaran->status }}</x-badge></dd>
            </div>
        </dl>

        @if (! in_array($lamaran->status, ['accepted', 'rejected', 'withdrawn'], true))
            <form method="POST" action="{{ route('hr.lamaran.status.update', $lamaran) }}" class="mt-6 space-y-4">
                @csrf
                @method('PATCH')
                @php
                    $statusOptions = match ($lamaran->status) {
                        'submitted' => ['reviewed' => 'Reviewed'],
                        'reviewed' => ['shortlisted' => 'Shortlisted', 'rejected' => 'Rejected'],
                        'shortlisted' => ['interview' => 'Interview', 'rejected' => 'Rejected'],
                        'interview' => ['accepted' => 'Accepted', 'rejected' => 'Rejected'],
                        default => [],
                    };
                @endphp
                <x-select name="status" label="Ubah Status" :options="$statusOptions" :selected="old('status')" />
                <x-button type="submit">Simpan</x-button>
            </form>
        @endif

        @if ($lamaran->status !== 'withdrawn' && $lamaran->cv && $lamaran->cv->scan_status === 'clean')
            <div class="mt-6">
                <x-button href="{{ route('hr.lamaran.cv.download', $lamaran) }}" variant="secondary">Unduh CV</x-button>
            </div>
        @endif
    </x-card>
@endsection
