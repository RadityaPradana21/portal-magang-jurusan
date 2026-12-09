{{-- KERANGKA HALAMAN DAFTAR (tabel + tombol aksi + paginasi). Salin ke resources/views/<modul>/..., ubah isi, JANGAN ubah susunan/jarak/kelas.
     Butuh: $items (hasil paginate). Nama route di bawah hanyalah contoh; pakai nama dari docs/08. --}}
@extends('layouts.app')

@section('title', 'Lowongan saya')
@section('heading', 'Lowongan saya')

@section('content')
    <div class="mb-6 flex justify-end">
        <x-button href="{{ route('hr.lowongan.create') }}">Tambah lowongan</x-button>
    </div>

    @if ($items->isEmpty())
        <x-card>
            <p class="text-ink-soft">Belum ada data.</p>
        </x-card>
    @else
        <x-table :heads="['Judul', 'Status', 'Aksi']">
            @foreach ($items as $item)
                <tr>
                    <td class="px-4 py-3">{{ $item->title }}</td>
                    <td class="px-4 py-3"><x-badge tone="success">{{ $item->status }}</x-badge></td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-2">
                            <x-button href="{{ route('hr.lowongan.edit', $item) }}" variant="secondary">Ubah</x-button>
                            <form method="POST" action="{{ route('hr.lowongan.destroy', $item) }}" data-confirm="Hapus data ini?">
                                @csrf
                                @method('DELETE')
                                <x-button type="submit" variant="danger">Hapus</x-button>
                            </form>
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
