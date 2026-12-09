@extends('layouts.app')

@section('title', 'Lowongan')
@section('heading', $item ? 'Ubah Lowongan' : 'Tambah Lowongan')

@section('content')
    <x-card class="max-w-2xl">
        <form method="POST" action="{{ $item ? route('hr.lowongan.update', $item) : route('hr.lowongan.store') }}" class="space-y-4">
            @csrf
            @if ($item)
                @method('PATCH')
            @endif

            <x-input name="title" label="Judul" :value="old('title', $item->title ?? '')" required />
            <x-select name="type" label="Jenis" :options="['magang' => 'Magang', 'kerja' => 'Kerja']" :selected="old('type', $item->type ?? '')" />
            <x-input name="location" label="Lokasi" :value="old('location', $item->location ?? '')" />
            <x-textarea name="description" label="Deskripsi" rows="6">{{ old('description', $item->description ?? '') }}</x-textarea>
            <x-textarea name="requirements" label="Persyaratan" rows="4">{{ old('requirements', $item->requirements ?? '') }}</x-textarea>
            <x-input name="deadline" label="Deadline" type="date" :value="old('deadline', optional($item?->deadline)->toDateString())" required />

            <div class="flex flex-wrap gap-3">
                <x-button type="submit">Simpan</x-button>
                <x-button href="{{ route('hr.lowongan.index') }}" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
