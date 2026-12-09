@extends('layouts.app')

@section('title', 'Lamaran Saya')
@section('heading', 'Lamaran Saya')

@section('content')
    @if ($applications->isEmpty())
        <x-card>
            <p class="text-ink-soft">Belum ada Lamaran.</p>
        </x-card>
    @else
        <x-table :heads="['Lowongan', 'Perusahaan', 'Tanggal', 'Status', 'Aksi']">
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
                    <td class="px-4 py-3">{{ $application->job->title }}</td>
                    <td class="px-4 py-3">{{ $application->job->company->name }}</td>
                    <td class="px-4 py-3">{{ $application->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3"><x-badge :tone="$statusTone">{{ $statusLabel }}</x-badge></td>
                    <td class="px-4 py-3">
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
