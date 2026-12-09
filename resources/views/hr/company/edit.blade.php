@extends('layouts.app')

@section('title', 'Profil Perusahaan')
@section('heading', 'Profil Perusahaan')

@section('content')
    <x-card class="max-w-2xl">
        <form method="POST" action="{{ route('hr.perusahaan.update') }}" class="space-y-4">
            @csrf
            @method('PATCH')

            <x-input name="name" label="Nama Perusahaan" :value="old('name', $company->name)" required />
            <x-input name="website" label="Website" :value="old('website', $company->website)" />
            <x-textarea name="description" label="Deskripsi" rows="6">{{ old('description', $company->description) }}</x-textarea>

            <div class="flex flex-wrap gap-3">
                <x-button type="submit">Simpan</x-button>
                <x-button href="{{ route('hr.dashboard') }}" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
