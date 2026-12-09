{{-- KERANGKA HALAMAN DETAIL (data + tombol aksi). Salin, ubah isi, JANGAN ubah susunan/jarak/kelas.
     Butuh: $item. Teks dari pengguna selalu {{ }} dan whitespace-pre-line bila perlu baris baru. --}}
@extends('layouts.app')

@section('title', 'Detail pelamar')
@section('heading', 'Detail pelamar')

@section('content')
    <p class="mb-4 text-sm"><a href="{{ route('hr.lowongan.index') }}" class="text-primary hover:underline">&larr; Kembali</a></p>

    <x-card title="Data pelamar" class="max-w-2xl">
        <dl class="space-y-4">
            <div>
                <dt class="text-sm text-ink-soft">Nama</dt>
                <dd class="text-ink">{{ $item->name }}</dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Status</dt>
                <dd><x-badge tone="warning">{{ $item->status }}</x-badge></dd>
            </div>
            <div>
                <dt class="text-sm text-ink-soft">Catatan</dt>
                <dd class="whitespace-pre-line text-ink">{{ $item->note }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-wrap gap-3">
            <x-button href="{{ route('hr.lowongan.index') }}" variant="secondary">Kembali</x-button>
        </div>
    </x-card>
@endsection
