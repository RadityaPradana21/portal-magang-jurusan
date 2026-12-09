{{-- KERANGKA HALAMAN FORM (buat/ubah). Salin, ubah isi, JANGAN ubah susunan/jarak/kelas.
     Butuh: $item (null saat membuat). Galat validasi tampil otomatis di bawah tiap kolom (komponen) dan sebagai ringkasan (layout). --}}
@extends('layouts.app')

@section('title', 'Lowongan')
@section('heading', 'Tambah lowongan')

@section('content')
    <x-card class="max-w-2xl">
        <form method="POST" action="{{ route('hr.lowongan.store') }}" class="space-y-4">
            @csrf

            <x-input name="title" label="Judul" :value="old('title', $item->title ?? '')" required />
            <x-select name="type" label="Jenis" :options="['magang' => 'Magang', 'kerja' => 'Kerja']" :selected="old('type', $item->type ?? '')" />
            <x-textarea name="description" label="Deskripsi" rows="6">{{ old('description', $item->description ?? '') }}</x-textarea>

            <div class="flex flex-wrap gap-3">
                <x-button type="submit">Simpan</x-button>
                <x-button href="{{ route('hr.lowongan.index') }}" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
