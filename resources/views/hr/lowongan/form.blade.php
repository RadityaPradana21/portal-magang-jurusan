@extends('layouts.app')

@section('title', $item ? 'Ubah Lowongan' : 'Tambah Lowongan')
@section('heading', $item ? 'Ubah Lowongan' : 'Tambah Lowongan')

@section('content')
    <x-card class="max-w-2xl">
        <form method="POST" action="{{ $item ? route('hr.lowongan.update', $item) : route('hr.lowongan.store') }}" class="space-y-4">
            @csrf
            @if ($item)
                @method('PUT')
            @endif

            <x-input name="title" label="Judul Lowongan (maksimal 160 karakter)" maxlength="160" :value="old('title', $item->title ?? '')" required />
            <x-select name="type" label="Jenis Lowongan" :options="['magang' => 'Magang', 'kerja' => 'Kerja']" :selected="old('type', $item->type ?? '')" required />
            <x-input name="location" label="Lokasi" maxlength="120" :value="old('location', $item->location ?? '')" />
            <x-textarea name="description" label="Deskripsi" rows="6" required>{{ old('description', $item->description ?? '') }}</x-textarea>
            <x-textarea name="requirements" label="Persyaratan" rows="6">{{ old('requirements', $item->requirements ?? '') }}</x-textarea>
            <x-input name="deadline" label="Batas Lamaran" type="date" min="{{ now()->toDateString() }}" :value="old('deadline', $item?->deadline?->format('Y-m-d'))" />

            <div class="flex flex-wrap gap-3">
                <x-button type="submit">Simpan</x-button>
                <x-button href="{{ route('hr.lowongan.index') }}" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
