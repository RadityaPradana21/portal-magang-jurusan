@extends('layouts.app')

@section('title', 'Mitra')
@section('heading', 'Mitra')

@section('content')
    <x-card class="mb-6">
        <form method="GET" action="{{ route('admin.mitra.index') }}" class="grid gap-4 sm:grid-cols-3 sm:items-end">
            <x-input name="q" label="Cari Mitra atau email" :value="$q" maxlength="100" />
            <div class="flex gap-2">
                <x-button type="submit">Cari</x-button>
                <x-button href="{{ route('admin.mitra.index') }}" variant="secondary">Atur ulang</x-button>
            </div>
        </form>
    </x-card>

    @if ($items->isEmpty())
        <x-card>
            <p class="text-ink-soft">Belum ada data Mitra.</p>
        </x-card>
    @else
        <x-table :heads="['Perusahaan', 'Email', 'Status', 'Aksi']">
            @foreach ($items as $item)
                <tr>
                    <td class="px-4 py-3">{{ $item->name }}</td>
                    <td class="px-4 py-3">{{ $item->owner->email }}</td>
                    <td class="px-4 py-3"><x-badge>{{ $item->verification_status }}</x-badge></td>
                    <td class="px-4 py-3">
                        <x-button href="{{ route('admin.mitra.show', $item) }}" variant="secondary">Detail</x-button>
                    </td>
                </tr>
            @endforeach
        </x-table>

        <div class="mt-6">{{ $items->links() }}</div>
    @endif
@endsection
