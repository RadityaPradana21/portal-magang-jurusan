@extends('layouts.guest')

@section('title', 'Daftar')
@section('heading', 'Daftar akun')

@section('content')
    <x-card class="max-w-2xl">
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <x-input name="name" label="Nama" :value="old('name')" required />
            <x-input name="email" label="Email" type="email" :value="old('email')" required />
            <x-select name="role" label="Peran" :options="['mahasiswa' => 'Mahasiswa', 'hr' => 'Mitra/HR']" :selected="old('role', 'mahasiswa')" required />
            <x-input name="company_name" label="Nama perusahaan (khusus Mitra/HR)" :value="old('company_name')" />
            <x-input name="password" label="Password" type="password" required />
            <x-input name="password_confirmation" label="Konfirmasi password" type="password" required />

            <x-input name="consent" label="Saya menyetujui penggunaan dan pengolahan data sesuai ketentuan portal." type="checkbox" value="1" @checked(old('consent')) />

            <div class="flex flex-wrap gap-3">
                <x-button type="submit">Daftar</x-button>
                <x-button href="{{ route('login') }}" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
