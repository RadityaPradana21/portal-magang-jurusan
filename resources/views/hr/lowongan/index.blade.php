@extends('layouts.app')

@section('title', 'Lowongan Saya')
@section('heading', 'Lowongan Saya')

@section('content')
    @if (! $company)
        <x-card>
            <p class="text-ink-soft">Profil Perusahaan Anda belum tersedia.</p>
            <x-button href="{{ route('hr.perusahaan.edit') }}" class="mt-4">Lengkapi profil Perusahaan</x-button>
        </x-card>
    @else
        <div class="mb-6 flex justify-end">
            <x-button href="{{ route('hr.lowongan.create') }}">Tambah Lowongan</x-button>
        </div>

        @if ($jobs->isEmpty())
            <x-card><p class="text-ink-soft">Anda belum memiliki Lowongan.</p></x-card>
        @else
            <x-table :heads="['Judul', 'Status', 'Pelamar', 'Tindakan']">
                @foreach ($jobs as $job)
                    @php
                        $statusLabels = ['draft' => 'Draf', 'pending_review' => 'Menunggu moderasi', 'published' => 'Terbit', 'rejected' => 'Ditolak', 'closed' => 'Ditutup'];
                    @endphp
                    <tr>
                        <td>{{ $job->title }}</td>
                        <td><x-badge>{{ $statusLabels[$job->status] ?? $job->status }}</x-badge></td>
                        <td>{{ $job->applications_count }}</td>
                        <td>
                            <div class="flex flex-wrap gap-2">
                                @if (in_array($job->status, ['draft', 'rejected'], true) && $job->applications_count === 0)
                                    <x-button href="{{ route('hr.lowongan.edit', $job) }}" variant="secondary">Ubah</x-button>
                                @endif
                                @if (in_array($job->status, ['draft', 'rejected'], true))
                                    <form method="POST" action="{{ route('hr.lowongan.submit', $job) }}" data-confirm="Ajukan Lowongan untuk moderasi?">
                                        @csrf
                                        @method('PATCH')
                                        <x-button type="submit">Ajukan</x-button>
                                    </form>
                                @endif
                                @if ($job->status === 'draft' && $job->applications_count === 0)
                                    <form method="POST" action="{{ route('hr.lowongan.destroy', $job) }}" data-confirm="Hapus draf Lowongan ini?">
                                        @csrf
                                        @method('DELETE')
                                        <x-button type="submit" variant="danger">Hapus</x-button>
                                    </form>
                                @endif
                                @if ($job->status === 'published')
                                    <x-button href="{{ route('hr.lowongan.pelamar.index', $job) }}" variant="secondary">Lihat Pelamar</x-button>
                                    <form method="POST" action="{{ route('hr.lowongan.close', $job) }}" data-confirm="Tutup Lowongan ini?">
                                        @csrf
                                        @method('PATCH')
                                        <x-button type="submit" variant="danger">Tutup</x-button>
                                    </form>
                                @elseif ($job->applications_count > 0)
                                    <x-button href="{{ route('hr.lowongan.pelamar.index', $job) }}" variant="secondary">Lihat Pelamar</x-button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>
            <div class="mt-6">{{ $jobs->links() }}</div>
        @endif
    @endif
@endsection
