@extends('layouts.app')

@section('title', 'Panduan komponen')
@section('heading', 'Panduan komponen UI')

@section('content')
    <p class="mb-6 text-ink-soft">Halaman ini hanya ada di lingkungan lokal. Gunakan komponen berikut; jangan membuat tombol atau input sendiri.</p>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-card title="Tombol">
            <div class="flex flex-wrap gap-3">
                <x-button>Utama</x-button>
                <x-button variant="secondary">Sekunder</x-button>
                <x-button variant="danger">Hapus</x-button>
                <x-button href="{{ route('home') }}" variant="secondary">Tautan bergaya tombol</x-button>
            </div>
            <p class="mt-4 text-sm text-ink-soft">Form yang menghapus data: beri atribut <code>data-confirm="Hapus data ini?"</code> pada tag form.</p>
        </x-card>

        <x-card title="Badge dan notifikasi">
            <div class="flex flex-wrap gap-2">
                <x-badge>Netral</x-badge>
                <x-badge tone="success">Diterima</x-badge>
                <x-badge tone="warning">Menunggu</x-badge>
                <x-badge tone="danger">Ditolak</x-badge>
            </div>
            <div class="mt-4 space-y-3">
                <x-alert type="success">Lowongan berhasil disimpan.</x-alert>
                <x-alert type="error">Terjadi kesalahan, coba lagi.</x-alert>
                <x-alert type="info">Informasi biasa.</x-alert>
            </div>
        </x-card>

        <x-card title="Form">
            <form class="space-y-4" action="#" method="GET">
                <x-input name="judul" label="Judul" placeholder="Contoh: Magang Web Developer" />
                <x-select name="jenis" label="Jenis" :options="['magang' => 'Magang', 'kerja' => 'Kerja']" selected="magang" />
                <x-textarea name="deskripsi" label="Deskripsi" rows="4"></x-textarea>
                <x-button type="submit">Simpan</x-button>
            </form>
        </x-card>

        <x-card title="Tabel">
            <x-table :heads="['Judul', 'Status']">
                <tr>
                    <td class="px-4 py-3">Magang Web Developer</td>
                    <td class="px-4 py-3"><x-badge tone="success">Terbit</x-badge></td>
                </tr>
                <tr>
                    <td class="px-4 py-3">Staf Jaringan</td>
                    <td class="px-4 py-3"><x-badge tone="warning">Menunggu</x-badge></td>
                </tr>
            </x-table>
        </x-card>
    </div>
@endsection
