@extends('layouts.app')

@section('title', 'Moderasi Lowongan')
@section('heading', 'Moderasi Lowongan')

@section('content')
    <x-card class="mb-6">
        <form method="GET" action="{{ route('admin.lowongan.index') }}" class="grid gap-4 sm:grid-cols-3 sm:items-end">
            <x-select name="status" label="Status" :options="[
                '' => 'Semua status',
                'pending_review' => 'Menunggu',
                'published' => 'Terbit',
                'rejected' => 'Ditolak',
                'closed' => 'Ditutup',
            ]" :selected="$status" />
            <div class="flex gap-2">
                <x-button type="submit">Cari</x-button>
                <x-button href="{{ route('admin.lowongan.index') }}" variant="secondary">Atur ulang</x-button>
            </div>
        </form>
    </x-card>

    @if ($items->isEmpty())
        <x-card>
            <p class="text-ink-soft">Belum ada Lowongan.</p>
        </x-card>
    @else
        <x-table :heads="['Judul', 'Perusahaan', 'Status', 'Aksi']">
            @foreach ($items as $item)
                <tr>
                    <td class="px-4 py-3">{{ $item->title }}</td>
                    <td class="px-4 py-3">{{ $item->company->name }}</td>
                    <td class="px-4 py-3"><x-badge>{{ $item->status }}</x-badge></td>
                    <td class="px-4 py-3">
                        <x-button href="{{ route('admin.lowongan.show', $item) }}" variant="secondary">Detail</x-button>
                    </td>
                </tr>
            @endforeach
        </x-table>

        <div class="mt-6">{{ $items->links() }}</div>
    @endif
@endsection
