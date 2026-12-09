@extends('layouts.app')

@section('title', 'Dasbor HR')
@section('heading', 'Dasbor')

@section('content')
    <div class="grid gap-4 sm:grid-cols-3">
        @foreach ($stats as $label => $value)
            <x-card>
                <p class="text-sm text-ink-soft">{{ $label }}</p>
                <p class="mt-1 text-3xl font-semibold text-ink">{{ $value }}</p>
            </x-card>
        @endforeach
    </div>

    <section class="mt-6">
        <h2 class="mb-4 text-xl font-semibold text-ink">Lamaran terbaru</h2>
        @if ($recent->isEmpty())
            <x-card>
                <p class="text-ink-soft">Belum ada Lamaran.</p>
            </x-card>
        @else
            <x-table :heads="['Pelamar', 'Lowongan', 'Status']">
                @foreach ($recent as $lamaran)
                    <tr>
                        <td class="px-4 py-3">{{ $lamaran->user->name }}</td>
                        <td class="px-4 py-3">{{ $lamaran->job->title }}</td>
                        <td class="px-4 py-3"><x-badge>{{ $lamaran->status }}</x-badge></td>
                    </tr>
                @endforeach
            </x-table>
        @endif
    </section>
@endsection
