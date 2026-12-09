@extends('layouts.app')

@section('title', 'Dasbor Admin')
@section('heading', 'Dasbor Admin')

@section('content')
    <div class="grid gap-4 sm:grid-cols-3">
        @foreach ($stats as $label => $value)
            <x-card>
                <p class="text-sm text-ink-soft">{{ $label }}</p>
                <p class="mt-1 text-3xl font-semibold text-ink">{{ $value }}</p>
            </x-card>
        @endforeach
    </div>

    <section class="mt-8">
        <h2 class="mb-4 text-xl font-semibold text-ink">Lowongan terbaru</h2>

        @if ($recent->isEmpty())
            <x-card>
                <p class="text-ink-soft">Belum ada data.</p>
            </x-card>
        @else
            <x-table :heads="['Judul', 'Perusahaan', 'Status']">
                @foreach ($recent as $item)
                    <tr>
                        <td class="px-4 py-3">{{ $item->title }}</td>
                        <td class="px-4 py-3">{{ $item->company->name }}</td>
                        <td class="px-4 py-3"><x-badge>{{ $item->status }}</x-badge></td>
                    </tr>
                @endforeach
            </x-table>
        @endif
    </section>
@endsection
