@extends('layouts.app')

@section('title', 'Verifikasi Mitra')
@section('heading', 'Verifikasi Mitra')

@section('content')
    <x-card>
        <form method="GET" action="{{ route('admin.mitra.index') }}" class="grid gap-4 sm:grid-cols-3">
            <x-input name="q" label="Cari Mitra" :value="$filters['q'] ?? ''" />
            <x-select name="status" label="Status" :options="['' => 'Semua status', 'pending' => 'Menunggu', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak']" :selected="$filters['status'] ?? ''" />
            <div class="flex items-end"><x-button type="submit">Cari</x-button></div>
        </form>
    </x-card>

    <div class="mt-6">
        @if ($companies->isEmpty())
            <x-card><p class="text-ink-soft">Tidak ada data Mitra yang sesuai.</p></x-card>
        @else
            <x-table :heads="['Perusahaan', 'Perwakilan HR', 'Status', 'Tindakan']">
                @foreach ($companies as $company)
                    @php
                        $statusLabels = ['pending' => 'Menunggu', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'];
                        $statusTones = ['pending' => 'warning', 'verified' => 'success', 'rejected' => 'danger'];
                    @endphp
                    <tr>
                        <td>
                            <p class="font-semibold">{{ $company->name }}</p>
                            @if ($company->rejection_reason)
                                <p class="mt-1 text-xs text-ink-soft">Alasan: {{ $company->rejection_reason }}</p>
                            @endif
                        </td>
                        <td>{{ $company->hr_name ?? 'Tidak tersedia' }}</td>
                        <td><x-badge :tone="$statusTones[$company->verification_status] ?? 'neutral'">{{ $statusLabels[$company->verification_status] ?? $company->verification_status }}</x-badge></td>
                        <td>
                            @if ($company->verification_status === 'pending')
                                <div class="flex flex-col gap-3">
                                    <form method="POST" action="{{ route('admin.mitra.approve', $company) }}">
                                        @csrf
                                        @method('PATCH')
                                        <x-button type="submit">Setujui</x-button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.mitra.reject', $company) }}" class="space-y-4">
                                        @csrf
                                        @method('PATCH')
                                        <x-input name="reason" label="Alasan penolakan" maxlength="255" required />
                                        <x-button type="submit" variant="danger">Tolak</x-button>
                                    </form>
                                </div>
                            @else
                                <span class="text-sm text-ink-soft">Tidak ada tindakan.</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-table>
            <div class="mt-6">{{ $companies->links() }}</div>
        @endif
    </div>
@endsection
