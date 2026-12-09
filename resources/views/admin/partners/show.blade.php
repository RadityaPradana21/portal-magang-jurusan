@extends('layouts.app')

@section('title', 'Detail Mitra')
@section('heading', 'Detail Mitra')

@section('content')
    <p class="mb-4 text-sm"><a href="{{ route('admin.mitra.index') }}" class="text-primary hover:underline">&larr; Kembali</a></p>

    <x-card class="max-w-2xl">
        <dl class="space-y-4">
            <div>
                <dt class="text-sm text-ink-soft">Nama Perusahaan</dt>
                <dd class="text-ink">{{ $company->name }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Email</dt>
                <dd class="text-ink">{{ $company->owner->email }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Status</dt>
                <dd><x-badge>{{ $company->verification_status }}</x-badge></dd>
            </div>
        </dl>

        @if ($company->verification_status === 'pending')
            <div class="mt-6 flex flex-wrap gap-3">
                <form method="POST" action="{{ route('admin.mitra.approve', $company) }}" data-confirm="Setujui Mitra ini?">
                    @csrf
                    <x-button type="submit">Setujui</x-button>
                </form>

                <form method="POST" action="{{ route('admin.mitra.reject', $company) }}" class="space-y-4" data-confirm="Tolak Mitra ini?">
                    @csrf
                    <x-textarea name="reason" label="Alasan penolakan" rows="4" required>{{ old('reason') }}</x-textarea>
                    <x-button type="submit" variant="danger">Tolak</x-button>
                </form>
            </div>
        @endif
    </x-card>
@endsection
