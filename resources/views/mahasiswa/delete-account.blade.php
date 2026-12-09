@extends('layouts.app')

@section('title', 'Hapus Akun')
@section('heading', 'Hapus Akun')

@section('content')
    <x-card title="Konfirmasi Penghapusan" class="max-w-2xl">
        <p class="mb-4 text-ink">Akun dan CV Anda akan dihapus. Data Lamaran akan dianonimkan. Tindakan ini tidak dapat dibatalkan.</p>

        <form method="POST" action="{{ route('mahasiswa.akun.delete') }}" class="space-y-4" data-confirm="Hapus akun Anda secara permanen?">
            @csrf
            @method('DELETE')

            <x-input name="password" label="Konfirmasi password" type="password" autocomplete="current-password" required />

            <div class="flex flex-wrap gap-3">
                <x-button type="submit" variant="danger">Hapus Akun</x-button>
                <x-button href="{{ route('mahasiswa.dashboard') }}" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
