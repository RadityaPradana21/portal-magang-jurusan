@extends('layouts.app')

@section('title', 'Lamar Lowongan')
@section('heading', 'Lamar Lowongan')

@section('content')
    <p class="mb-6 max-w-2xl text-sm leading-6 text-ink-soft">Lengkapi Lamaran Anda untuk peluang di <span class="font-semibold text-ink">{{ $job->company->name }}</span>.</p>

    <x-card title="{{ $job->title }}" class="max-w-2xl">
        <form method="POST" action="{{ route('mahasiswa.lowongan.apply', $job) }}" class="space-y-4">
            @csrf

            <p class="rounded-xl bg-muted p-4 text-sm leading-6 text-ink-soft">Lamaran membutuhkan CV yang telah dinyatakan aman dan persetujuan berbagi CV ke Mitra yang aktif.</p>
            @unless ($hasSafeCv)
                <x-alert type="error">Anda belum memiliki CV yang dinyatakan aman.</x-alert>
                <x-button href="{{ route('mahasiswa.profil.edit') }}" variant="secondary">Buka Profil dan CV</x-button>
            @endunless
            @unless ($hasConsent)
                <x-alert type="error">Persetujuan berbagi CV ke Mitra belum aktif.</x-alert>
                <x-button href="{{ route('mahasiswa.consent.index') }}" variant="secondary">Atur Persetujuan</x-button>
            @endunless
            @if ($errors->has('cv'))
                <x-alert type="error">{{ $errors->first('cv') }}</x-alert>
                <x-button href="{{ route('mahasiswa.profil.edit') }}" variant="secondary">Buka Profil dan CV</x-button>
            @endif
            @if ($errors->has('consent'))
                <x-alert type="error">{{ $errors->first('consent') }}</x-alert>
                <x-button href="{{ route('mahasiswa.consent.index') }}" variant="secondary">Atur Persetujuan</x-button>
            @endif

            <x-textarea name="cover_note" label="Catatan lamaran (opsional)" rows="6">{{ old('cover_note') }}</x-textarea>

            <div class="flex flex-wrap gap-3">
                <x-button type="submit">Kirim Lamaran</x-button>
                <x-button href="{{ route('mahasiswa.lowongan.show', $job) }}" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
