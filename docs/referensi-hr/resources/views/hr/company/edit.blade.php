@extends('layouts.hr')

@section('title', 'Profil Perusahaan')
@section('page-heading', 'Profil Perusahaan')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-slate-900">Informasi perusahaan</h2>
            <p class="mt-1 text-sm text-slate-600">Perbarui profil yang akan dilihat oleh para pencari kerja.</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <form id="company-profile-form" action="{{ route('hr.company-profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-slate-700">Nama perusahaan</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $company->name) }}" required maxlength="150"
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="industry" class="mb-2 block text-sm font-medium text-slate-700">Industri</label>
                    <input id="industry" name="industry" type="text" value="{{ old('industry', $company->industry) }}" required maxlength="100"
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
                    @error('industry') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="description" class="mb-2 block text-sm font-medium text-slate-700">Deskripsi perusahaan</label>
                <textarea id="description" name="description" rows="5" required maxlength="5000"
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-100">{{ old('description', $company->description) }}</textarea>
                @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="address" class="mb-2 block text-sm font-medium text-slate-700">Alamat</label>
                <textarea id="address" name="address" rows="2" required maxlength="255"
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-100">{{ old('address', $company->address) }}</textarea>
                @error('address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="website" class="mb-2 block text-sm font-medium text-slate-700">Website <span class="font-normal text-slate-400">(opsional)</span></label>
                    <input id="website" name="website" type="url" value="{{ old('website', $company->website) }}" maxlength="255" placeholder="https://contoh.co.id"
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
                    @error('website') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="phone" class="mb-2 block text-sm font-medium text-slate-700">Nomor telepon</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone', $company->phone) }}" required maxlength="20"
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
                    @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="logo" class="mb-2 block text-sm font-medium text-slate-700">Logo perusahaan</label>
                @if ($company->logo_path)
                    <div class="mb-4 flex items-center gap-4 rounded-xl bg-slate-50 p-4">
                        <img src="{{ asset('storage/'.$company->logo_path) }}" alt="Logo {{ $company->name }}" class="h-16 w-16 rounded-lg border border-slate-200 bg-white object-contain p-1">
                        <div>
                            <p class="text-sm font-medium text-slate-800">Logo saat ini</p>
                            <p class="text-xs text-slate-500">Unggah logo baru untuk menggantinya.</p>
                        </div>
                    </div>
                @endif
                <input id="logo" name="logo" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                       class="block w-full rounded-xl border border-slate-300 bg-white text-sm text-slate-600 file:mr-4 file:border-0 file:bg-blue-50 file:px-4 file:py-3 file:font-semibold file:text-blue-800 hover:file:bg-blue-100">
                <p class="mt-1 text-xs text-slate-500">Format JPG, JPEG, atau PNG. Maksimal 2 MB.</p>
                @error('logo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            </form>
            <div class="mt-6 flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-5">
                @if ($company->exists)
                    <form action="{{ route('hr.company-profile.destroy') }}" method="POST" class="mr-auto" onsubmit="return confirm('Hapus profil perusahaan? Semua lowongan dan lamaran terkait juga akan terhapus.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-xl border border-red-200 px-5 py-3 text-sm font-semibold text-red-700 hover:bg-red-50">Hapus Profil</button>
                    </form>
                @endif
                <a href="{{ route('hr.dashboard') }}" class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
                <button type="submit" form="company-profile-form" class="rounded-xl bg-blue-900 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-950 focus:outline-none focus:ring-4 focus:ring-blue-200">Simpan Profil</button>
            </div>
        </div>
    </div>
@endsection
