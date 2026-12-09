@extends('layouts.app')

@section('title', 'Pelamar')
@section('heading', 'Pelamar')

@section('content')
    <p class="mb-4 text-sm">
        <a href="{{ route('hr.lowongan.index') }}" class="text-primary hover:underline">&larr; Kembali</a>
    </p>

    @if ($items->isEmpty())
        <x-card>
            <p class="text-ink-soft">Belum ada Pelamar.</p>
        </x-card>
    @else
        <x-table :heads="['Nama', 'NIM', 'Telepon', 'Status', 'Aksi']">
            @foreach ($items as $lamaran)
                @php
                    $profile = $lamaran->user->studentProfile;
                    $showIdentity = in_array($lamaran->status, ['shortlisted', 'interview', 'accepted', 'rejected'], true);
                @endphp
                <tr>
                    <td class="px-4 py-3">{{ $lamaran->user->name }}</td>
                    <td class="px-4 py-3">{{ $showIdentity ? ($profile->nim ?? '-') : '••••' }}</td>
                    <td class="px-4 py-3">{{ $showIdentity ? ($profile->phone ?? '-') : '••••' }}</td>
                    <td class="px-4 py-3"><x-badge>{{ $lamaran->status }}</x-badge></td>
                    <td class="px-4 py-3">
                        <x-button href="{{ route('hr.lamaran.show', $lamaran) }}" variant="secondary">Lihat</x-button>
                    </td>
                </tr>
            @endforeach
        </x-table>

        <div class="mt-6">
            {{ $items->links() }}
        </div>
    @endif
@endsection
