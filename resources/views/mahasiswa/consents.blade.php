@extends('layouts.app')

@section('title', 'Persetujuan Data')
@section('heading', 'Persetujuan Data')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <p class="max-w-2xl text-sm leading-6 text-ink-soft">Kelola izin penggunaan CV Anda untuk proses seleksi Lowongan oleh Mitra.</p>
        @if ($active->isNotEmpty())
            <form method="POST" action="{{ route('mahasiswa.consent.revoke') }}">
                @csrf
                @method('PATCH')
                <x-button type="submit" variant="danger">Cabut Persetujuan</x-button>
            </form>
        @else
            <form method="POST" action="{{ route('mahasiswa.consent.grant') }}">
                @csrf
                <x-button type="submit">Beri Persetujuan</x-button>
            </form>
        @endif
    </div>

    <x-card title="Berbagi CV ke Mitra" class="max-w-3xl">
        <dl class="space-y-4">
            <div>
                <dt class="text-sm text-ink-soft">Tujuan</dt>
                <dd class="leading-6 text-ink">Memberikan CV Anda kepada Mitra untuk proses seleksi Lowongan.</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Versi persetujuan</dt>
                <dd class="text-ink">{{ $history->first()?->version ?? 'v1' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Status</dt>
                <dd>
                    @if ($active->isNotEmpty())
                        <x-badge tone="success">Aktif</x-badge>
                    @else
                        <x-badge tone="warning">Dicabut</x-badge>
                    @endif
                </dd>
            </div>
        </dl>
    </x-card>

    <section class="mt-6">
        <h2 class="mb-4 text-xl font-bold tracking-tight text-ink">Riwayat Persetujuan</h2>

        @if ($history->isEmpty())
            <x-card>
                <p class="text-ink-soft">Belum ada riwayat Persetujuan.</p>
            </x-card>
        @else
            <x-table :heads="['Tujuan', 'Versi', 'Diberikan', 'Dicabut', 'Status']">
                @foreach ($history as $consent)
                    <tr>
                        <td class="px-4 py-3">Berbagi CV ke Mitra</td>
                        <td class="px-4 py-3">{{ $consent->version }}</td>
                        <td class="px-4 py-3">{{ $consent->granted_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3">{{ $consent->revoked_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td class="px-4 py-3">
                            @if ($consent->revoked_at)
                                <x-badge tone="warning">Dicabut</x-badge>
                            @else
                                <x-badge tone="success">Aktif</x-badge>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-table>
        @endif
    </section>
@endsection
