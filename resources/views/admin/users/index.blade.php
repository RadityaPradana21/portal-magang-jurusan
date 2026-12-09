@extends('layouts.app')

@section('title', 'Pengguna')
@section('heading', 'Pengguna')

@section('content')
    <x-card class="mb-6">
        <form method="GET" action="{{ route('admin.users.index') }}" class="grid gap-4 sm:grid-cols-3 sm:items-end">
            <x-input name="q" label="Cari nama atau email" :value="$q" maxlength="100" />
            <div class="flex gap-2">
                <x-button type="submit">Cari</x-button>
                <x-button href="{{ route('admin.users.index') }}" variant="secondary">Atur ulang</x-button>
            </div>
        </form>
    </x-card>

    @if ($items->isEmpty())
        <x-card>
            <p class="text-ink-soft">Tidak ada pengguna yang cocok.</p>
        </x-card>
    @else
        <x-table :heads="['Nama', 'Email', 'Peran', 'Status', 'Aksi']">
            @foreach ($items as $item)
                <tr>
                    <td class="px-4 py-3">{{ $item->name }}</td>
                    <td class="px-4 py-3">{{ $item->email }}</td>
                    <td class="px-4 py-3">{{ $item->role }}</td>
                    <td class="px-4 py-3"><x-badge>{{ $item->status }}</x-badge></td>
                    <td class="px-4 py-3">
                        @if ($item->id !== auth()->id())
                            @if ($item->status === 'suspended')
                                <form method="POST" action="{{ route('admin.users.activate', $item) }}" data-confirm="Aktifkan pengguna ini?">
                                    @csrf
                                    <x-button type="submit" variant="secondary">Aktifkan</x-button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.users.suspend', $item) }}" data-confirm="Suspend pengguna ini?">
                                    @csrf
                                    <x-button type="submit" variant="danger">Suspend</x-button>
                                </form>
                            @endif
                        @else
                            <span class="text-sm text-ink-soft">Akun sendiri</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </x-table>

        <div class="mt-6">{{ $items->links() }}</div>
    @endif
@endsection
