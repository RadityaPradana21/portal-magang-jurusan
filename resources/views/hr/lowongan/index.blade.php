@extends('layouts.app')

@section('title', 'Lowongan saya')
@section('heading', 'Lowongan saya')

@section('content')
    <div class="mb-6 flex justify-end">
        <x-button href="{{ route('hr.lowongan.create') }}">Tambah Lowongan</x-button>
    </div>

    @if ($items->isEmpty())
        <x-card>
            <p class="text-ink-soft">Belum ada Lowongan.</p>
        </x-card>
    @else
        <x-table :heads="['Judul', 'Status', 'Pelamar', 'Aksi']">
            @foreach ($items as $item)
                <tr>
                    <td class="px-4 py-3">{{ $item->title }}</td>
                    <td class="px-4 py-3"><x-badge>{{ $item->status }}</x-badge></td>
                    <td class="px-4 py-3">{{ $item->applications_count }}</td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-2">
                            @if ($item->applications_count === 0)
                                <x-button href="{{ route('hr.lowongan.edit', $item) }}" variant="secondary">Ubah</x-button>
                            @endif

                            @if (in_array($item->status, ['draft', 'rejected'], true) && $item->applications_count === 0)
                                <form method="POST" action="{{ route('hr.lowongan.submit', $item) }}">
                                    @csrf
                                    @method('PATCH')
                                    <x-button type="submit" variant="secondary">Ajukan</x-button>
                                </form>
                            @endif

                            @if ($item->status !== 'closed')
                                <form method="POST" action="{{ route('hr.lowongan.close', $item) }}" data-confirm="Tutup Lowongan ini?">
                                    @csrf
                                    @method('PATCH')
                                    <x-button type="submit" variant="secondary">Tutup</x-button>
                                </form>
                            @endif

                            @if ($item->status === 'draft' && $item->applications_count === 0)
                                <form method="POST" action="{{ route('hr.lowongan.destroy', $item) }}" data-confirm="Hapus Lowongan ini?">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" variant="danger">Hapus</x-button>
                                </form>
                            @endif

                            <x-button href="{{ route('hr.lowongan.lamaran.index', $item) }}" variant="secondary">Pelamar</x-button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-table>

        <div class="mt-6">
            {{ $items->links() }}
        </div>
    @endif
@endsection
