@extends('layouts.hr')

@php
    $isEdit = $vacancy->exists;
    $formTitle = $isEdit ? 'Edit Lowongan' : 'Tambah Lowongan';
@endphp

@section('title', $formTitle)
@section('page-heading', $formTitle)

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-900">{{ $formTitle }}</h2>
            <p class="mt-1 text-sm text-slate-600">Lengkapi informasi lowongan dengan jelas dan akurat.</p>
        </div>

        <form action="{{ $isEdit ? route('hr.vacancies.update', $vacancy) : route('hr.vacancies.store') }}" method="POST" class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="title" class="mb-2 block text-sm font-medium text-slate-700">Judul lowongan</label>
                    <input id="title" name="title" type="text" value="{{ old('title', $vacancy->title) }}" required maxlength="150"
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
                    @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="type" class="mb-2 block text-sm font-medium text-slate-700">Tipe lowongan</label>
                    <select id="type" name="type" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
                        <option value="">Pilih tipe</option>
                        <option value="magang" @selected(old('type', $vacancy->type) === 'magang')>Magang</option>
                        <option value="kerja" @selected(old('type', $vacancy->type) === 'kerja')>Kerja</option>
                    </select>
                    @error('type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="location" class="mb-2 block text-sm font-medium text-slate-700">Lokasi</label>
                    <input id="location" name="location" type="text" value="{{ old('location', $vacancy->location) }}" required maxlength="150"
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
                    @error('location') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="quota" class="mb-2 block text-sm font-medium text-slate-700">Kuota</label>
                    <input id="quota" name="quota" type="number" min="1" max="1000" value="{{ old('quota', $vacancy->quota) }}" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
                    @error('quota') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="deadline" class="mb-2 block text-sm font-medium text-slate-700">Batas akhir pendaftaran</label>
                    <input id="deadline" name="deadline" type="date" value="{{ old('deadline', $vacancy->deadline ? $vacancy->deadline->format('Y-m-d') : '') }}" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
                    @error('deadline') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                @if ($isEdit)
                    <div>
                        <label for="status" class="mb-2 block text-sm font-medium text-slate-700">Status publikasi</label>
                        <select id="status" name="status" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
                            <option value="open" @selected(old('status', $vacancy->status) === 'open')>Buka</option>
                            <option value="closed" @selected(old('status', $vacancy->status) === 'closed')>Tutup</option>
                        </select>
                        @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                @endif
            </div>

            <div>
                <label for="description" class="mb-2 block text-sm font-medium text-slate-700">Deskripsi pekerjaan</label>
                <textarea id="description" name="description" rows="6" required maxlength="5000"
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100">{{ old('description', $vacancy->description) }}</textarea>
                @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="requirements" class="mb-2 block text-sm font-medium text-slate-700">Kualifikasi dan persyaratan</label>
                <textarea id="requirements" name="requirements" rows="6" required maxlength="5000"
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100">{{ old('requirements', $vacancy->requirements) }}</textarea>
                @error('requirements') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-5">
                <a href="{{ route('hr.vacancies.index') }}" class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-xl bg-blue-900 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-950 focus:outline-none focus:ring-4 focus:ring-blue-200">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Terbitkan Lowongan' }}
                </button>
            </div>
        </form>
    </div>
@endsection
