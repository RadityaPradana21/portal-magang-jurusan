@extends('layouts.app')

@section('title', 'Detail Lowongan')
@section('heading', 'Detail Lowongan')

@section('content')
    <p class="mb-4 text-sm"><a href="{{ route('admin.lowongan.index') }}" class="text-primary hover:underline">&larr; Kembali</a></p>

    <x-card class="max-w-2xl">
        <dl class="space-y-4">
            <div>
                <dt class="text-sm text-ink-soft">Judul</dt>
                <dd class="text-ink">{{ $job->title }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Perusahaan</dt>
                <dd class="text-ink">{{ $job->company->name }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Status</dt>
                <dd><x-badge>{{ $job->status }}</x-badge></dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Deskripsi</dt>
                <dd class="whitespace-pre-line text-ink">{{ $job->description }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-wrap gap-3">
            @if ($job->status === 'pending_review')
                <form method="POST" action="{{ route('admin.lowongan.approve', $job) }}" data-confirm="Setujui Lowongan ini?">
                    @csrf
                    <x-button type="submit">Setujui</x-button>
                </form>

                <form method="POST" action="{{ route('admin.lowongan.reject', $job) }}" class="space-y-4" data-confirm="Tolak Lowongan ini?">
                    @csrf
                    <x-textarea name="note" label="Catatan penolakan" rows="4" required>{{ old('note') }}</x-textarea>
                    <x-button type="submit" variant="danger">Tolak</x-button>
                </form>
            @elseif ($job->status !== 'closed')
                <form method="POST" action="{{ route('admin.lowongan.close', $job) }}" data-confirm="Tutup Lowongan ini?">
                    @csrf
                    <x-button type="submit" variant="danger">Tutup</x-button>
                </form>
            @endif
        </div>
    </x-card>
@endsection
