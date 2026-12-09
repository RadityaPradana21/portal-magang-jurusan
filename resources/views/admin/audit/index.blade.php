@extends('layouts.app')

@section('title', 'Audit log')
@section('heading', 'Audit log')

@section('content')
    <x-card class="mb-6">
        <form method="GET" action="{{ route('admin.audit.index') }}" class="grid gap-4 sm:grid-cols-4 sm:items-end">
            <x-input name="date" label="Tanggal" type="date" :value="$validated['date'] ?? ''" />
            <x-select name="action" label="Aksi" :options="['' => 'Semua aksi'] + $actions->mapWithKeys(fn ($action) => [$action => $action])->all()" :selected="$validated['action'] ?? ''" />
            <x-input name="user_id" label="ID pengguna" :value="$validated['user_id'] ?? ''" />
            <div class="flex gap-2">
                <x-button type="submit">Cari</x-button>
                <x-button href="{{ route('admin.audit.index') }}" variant="secondary">Atur ulang</x-button>
            </div>
        </form>
    </x-card>

    @if ($items->isEmpty())
        <x-card>
            <p class="text-ink-soft">Tidak ada entri audit yang cocok.</p>
        </x-card>
    @else
        <x-table :heads="['Waktu', 'Aksi', 'Pengguna', 'Entitas', 'IP']">
            @foreach ($items as $item)
                <tr>
                    <td class="px-4 py-3">{{ $item->created_at }}</td>
                    <td class="px-4 py-3">{{ $item->action }}</td>
                    <td class="px-4 py-3">{{ $item->user_name ?? 'Tidak ada' }}</td>
                    <td class="px-4 py-3">{{ $item->entity_type ? $item->entity_type . ':' . $item->entity_id : '-' }}</td>
                    <td class="px-4 py-3">{{ $item->ip }}</td>
                </tr>
            @endforeach
        </x-table>

        <div class="mt-6">{{ $items->links() }}</div>
    @endif
@endsection
