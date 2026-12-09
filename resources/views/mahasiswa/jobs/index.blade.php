@extends('layouts.app')

@section('title', 'Cari Lowongan')
@section('heading', 'Cari Lowongan')

@section('content')
    <div class="mb-6 flex justify-end">
        <form method="GET" action="{{ route('mahasiswa.lowongan.index') }}" class="grid gap-4 sm:grid-cols-3">
            <x-input name="q" label="Kata kunci" :value="$search" />
            <x-select name="type" label="Jenis Lowongan" :options="['' => 'Semua jenis', 'magang' => 'Magang', 'kerja' => 'Kerja']" :selected="$type" />
            <x-button type="submit">Cari</x-button>
        </form>
    </div>

    @if ($jobs->isEmpty())
        <x-card>
            <p class="text-ink-soft">Tidak ada Lowongan yang cocok.</p>
        </x-card>
    @else
        <x-table :heads="['Lowongan', 'Perusahaan', 'Jenis', 'Batas lamaran', 'Aksi']">
            @foreach ($jobs as $job)
                <tr>
                    <td class="px-4 py-3">{{ $job->title }}</td>
                    <td class="px-4 py-3">{{ $job->company->name }}</td>
                    <td class="px-4 py-3">{{ ucfirst($job->type) }}</td>
                    <td class="px-4 py-3">{{ $job->deadline?->format('d/m/Y') ?? 'Tidak ditentukan' }}</td>
                    <td class="px-4 py-3">
                        <x-button href="{{ route('mahasiswa.lowongan.show', $job) }}" variant="secondary">Lihat</x-button>
                    </td>
                </tr>
            @endforeach
        </x-table>

        <div class="mt-6">
            {{ $jobs->links() }}
        </div>
    @endif
@endsection
