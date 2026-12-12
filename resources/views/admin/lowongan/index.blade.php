@extends('layouts.app')

@section('title', 'Moderasi Lowongan')
@section('heading', 'Moderasi Lowongan')

@section('content')
    <x-card>
        <form method="GET" action="{{ route('admin.lowongan.index') }}" class="grid gap-4 sm:grid-cols-3">
            <x-input name="q" label="Cari Lowongan atau Perusahaan" :value="$filters['q'] ?? ''" />
            <x-select name="status" label="Status" :options="['' => 'Semua status', 'draft' => 'Draf', 'pending_review' => 'Menunggu moderasi', 'published' => 'Terbit', 'rejected' => 'Ditolak', 'closed' => 'Ditutup']" :selected="$filters['status'] ?? ''" />
            <div class="flex items-end"><x-button type="submit">Cari</x-button></div>
        </form>
    </x-card>

    <div class="mt-6">
        @if ($jobs->isEmpty())
            <x-card><p class="text-ink-soft">Tidak ada Lowongan yang sesuai.</p></x-card>
        @else
            <x-table :heads="['Lowongan', 'Perusahaan', 'Status', 'Tindakan']">
                @foreach ($jobs as $job)
                    @php
                        $statusLabels = ['draft' => 'Draf', 'pending_review' => 'Menunggu moderasi', 'published' => 'Terbit', 'rejected' => 'Ditolak', 'closed' => 'Ditutup'];
                    @endphp
                    <tr>
                        <td>
                            <p class="font-semibold">{{ $job->title }}</p>
                            @if ($job->review_note)
                                <p class="mt-1 text-xs text-ink-soft">Catatan: {{ $job->review_note }}</p>
                            @endif
                        </td>
                        <td>{{ $job->company_name ?? 'Tidak tersedia' }}</td>
                        <td><x-badge>{{ $statusLabels[$job->status] ?? $job->status }}</x-badge></td>
                        <td>
                            @if ($job->status === 'pending_review')
                                <div class="flex flex-col gap-3">
                                    <form method="POST" action="{{ route('admin.lowongan.approve', $job) }}">
                                        @csrf
                                        @method('PATCH')
                                        <x-button type="submit">Setujui</x-button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.lowongan.reject', $job) }}" class="space-y-4">
                                        @csrf
                                        @method('PATCH')
                                        <x-input name="reason" label="Catatan penolakan" maxlength="255" required />
                                        <x-button type="submit" variant="danger">Tolak</x-button>
                                    </form>
                                </div>
                            @elseif ($job->status === 'published')
                                <form method="POST" action="{{ route('admin.lowongan.close', $job) }}" data-confirm="Tutup Lowongan ini?">
                                    @csrf
                                    @method('PATCH')
                                    <x-button type="submit" variant="secondary">Tutup</x-button>
                                </form>
                            @else
                                <span class="text-sm text-ink-soft">Tidak ada tindakan.</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-table>
            <div class="mt-6">{{ $jobs->links() }}</div>
        @endif
    </div>
@endsection
