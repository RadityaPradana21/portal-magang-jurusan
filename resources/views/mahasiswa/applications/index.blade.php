@extends('layouts.app')

@section('title', 'Lamaran Saya')
@section('heading', 'Lamaran Saya')

@section('content')
    <p class="mb-6 max-w-3xl text-sm leading-6 text-ink-soft">Lihat perkembangan proses seleksi dan kelola Lamaran yang masih dapat Anda tarik.</p>

    @if ($applications->isEmpty())
        <x-card class="py-10 text-center sm:py-12">
            <h2 class="text-lg font-bold text-ink">Belum ada Lamaran</h2>
            <p class="mt-2 text-sm text-ink-soft">Lowongan yang Anda lamar akan muncul di halaman ini.</p>
            <x-button href="{{ route('mahasiswa.lowongan.index') }}" class="mt-5">Cari Lowongan</x-button>
        </x-card>
    @else
        <x-table :heads="['Lowongan', 'Perusahaan', 'Tanggal', 'Status', 'Aksi']" class="[&_tr:hover]:bg-muted/50">
            @foreach ($applications as $application)
                @php
                    $statusLabels = [
                        'submitted' => ['Dikirim', 'neutral'],
                        'reviewed' => ['Ditinjau', 'warning'],
                        'shortlisted' => ['Masuk daftar pilihan', 'success'],
                        'interview' => ['Wawancara', 'warning'],
                        'accepted' => ['Diterima', 'success'],
                        'rejected' => ['Ditolak', 'danger'],
                        'withdrawn' => ['Ditarik', 'neutral'],
                    ];
                    [$statusLabel, $statusTone] = $statusLabels[$application->status] ?? [$application->status, 'neutral'];
                @endphp
                <tr>
                    <td class="min-w-48 font-semibold">{{ $application->job->title }}</td>
                    <td class="min-w-40">{{ $application->job->company->name }}</td>
                    <td class="whitespace-nowrap">{{ $application->created_at->format('d/m/Y') }}</td>
                    <td class="whitespace-nowrap"><x-badge :tone="$statusTone">{{ $statusLabel }}</x-badge></td>
                    <td class="whitespace-nowrap">
                        @if (! in_array($application->status, ['accepted', 'rejected', 'withdrawn'], true))
                            <form method="POST" action="{{ route('mahasiswa.lamaran.withdraw', $application) }}" data-confirm="Tarik Lamaran ini?">
                                @csrf
                                @method('PATCH')
                                <x-button type="submit" variant="secondary">Tarik Lamaran</x-button>
                            </form>
                        @else
                            <span class="text-ink-soft">-</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </x-table>

        <div class="mt-6">
            {{ $applications->links() }}
        </div>
    @endif
@endsection
