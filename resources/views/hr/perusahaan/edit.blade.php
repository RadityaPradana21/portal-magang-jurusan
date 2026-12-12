@extends('layouts.app')

@section('title', 'Profil Perusahaan')
@section('heading', 'Profil Perusahaan')

@section('content')
    <x-card class="max-w-2xl">
        @if ($company)
            <div class="mb-6">
                <p class="text-sm text-ink-soft">Status verifikasi</p>
                <p class="mt-2">
                    @php
                        $statusLabels = ['pending' => 'Menunggu verifikasi', 'verified' => 'Terverifikasi', 'rejected' => 'Perlu diperbaiki'];
                        $statusTones = ['pending' => 'warning', 'verified' => 'success', 'rejected' => 'danger'];
                    @endphp
                    <x-badge :tone="$statusTones[$company->verification_status] ?? 'neutral'">{{ $statusLabels[$company->verification_status] ?? $company->verification_status }}</x-badge>
                </p>
                @if ($company->rejection_reason)
                    <p class="mt-3 text-sm text-ink-soft">Catatan Admin: {{ $company->rejection_reason }}</p>
                @endif
            </div>
        @else
            <x-alert type="info">Profil baru akan berstatus menunggu verifikasi Admin.</x-alert>
        @endif

        <form method="POST" action="{{ $company ? route('hr.perusahaan.update') : route('hr.perusahaan.store') }}" class="mt-6 space-y-4">
            @csrf
            @if ($company)
                @method('PUT')
            @endif
            <x-input name="name" label="Nama Perusahaan" maxlength="160" :value="old('name', $company->name ?? '')" required />
            <x-input name="website" label="Situs web" type="url" maxlength="190" :value="old('website', $company->website ?? '')" />
            <x-textarea name="description" label="Deskripsi Perusahaan" rows="6">{{ old('description', $company->description ?? '') }}</x-textarea>
            <div class="flex flex-wrap gap-3">
                <x-button type="submit">Simpan</x-button>
                <x-button href="{{ route('hr.dashboard') }}" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
