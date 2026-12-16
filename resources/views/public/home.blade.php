@extends('layouts.app')

@section('title', 'Beranda Portal Magang Jurusan')
@section('heading', 'Bangun langkah karier Anda melalui pengalaman magang yang bermakna')

@section('content')
    <section class="grid gap-4 lg:grid-cols-2" aria-label="Peluang magang untuk perjalanan karier Anda">
        <x-card>
            <p class="mb-4 text-sm font-semibold uppercase tracking-wide text-primary">WONG MAJU</p>
            <p class="mb-6 text-lg leading-8 text-ink-soft">
                Temukan informasi Lowongan magang, ajukan Lamaran, dan pantau prosesnya melalui satu Portal Magang Jurusan.
            </p>

            <div class="flex flex-wrap gap-3">
                <x-button href="{{ route('mahasiswa.lowongan.index') }}">Jelajahi Lowongan</x-button>
                <x-button href="{{ route('register') }}" variant="secondary">Mulai Sekarang</x-button>
            </div>

            <p class="mt-4 text-sm text-ink-soft">
                Akses daftar Lowongan tersedia bagi Mahasiswa yang sudah masuk.
            </p>
        </x-card>

        <x-card>
            <div class="mb-6 rounded-xl bg-muted p-4">
                <img
                    src="{{ asset('images/brand/wong-maju-logo-light.png') }}"
                    data-theme-logo
                    data-light-src="{{ asset('images/brand/wong-maju-logo-light.png') }}"
                    data-dark-src="{{ asset('images/brand/wong-maju-logo-dark.png') }}"
                    alt="WONG MAJU - Lowongan Magang Jurusan"
                    class="block w-full object-contain"
                >
            </div>
            <h2 class="mb-4 text-lg font-bold tracking-tight text-ink">Satu alur untuk memulai</h2>
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-xl border border-line bg-muted p-4">
                    <p class="mb-2 text-sm font-semibold text-primary">01</p>
                    <p class="text-sm font-semibold text-ink">Daftar</p>
                    <p class="mt-2 text-sm text-ink-soft">Buat akun sesuai peran Anda.</p>
                </div>
                <div class="rounded-xl border border-line bg-muted p-4">
                    <p class="mb-2 text-sm font-semibold text-primary">02</p>
                    <p class="text-sm font-semibold text-ink">Temukan</p>
                    <p class="mt-2 text-sm text-ink-soft">Cari peluang yang sesuai.</p>
                </div>
                <div class="rounded-xl border border-line bg-muted p-4">
                    <p class="mb-2 text-sm font-semibold text-primary">03</p>
                    <p class="text-sm font-semibold text-ink">Pantau</p>
                    <p class="mt-2 text-sm text-ink-soft">Ikuti perkembangan Lamaran Anda.</p>
                </div>
            </div>
        </x-card>
    </section>

    <section id="tentang" class="mt-6">
        <h2 class="mb-4 text-xl font-bold tracking-tight text-ink">Tentang Portal</h2>
        <div class="grid gap-4 md:grid-cols-2">
            <x-card>
                <h3 class="mb-4 text-lg font-semibold text-ink">Untuk Mahasiswa</h3>
                <p class="text-ink-soft">
                    Portal membantu Anda menemukan Lowongan, mengirim Lamaran, dan memantau tahapan seleksi dengan lebih teratur.
                </p>
            </x-card>
            <x-card>
                <h3 class="mb-4 text-lg font-semibold text-ink">Untuk Perusahaan dan Mitra</h3>
                <p class="text-ink-soft">
                    HR/Mitra dapat mengelola profil Perusahaan dan Lowongan. Profil perusahaan melalui verifikasi Admin sebelum Lowongan dikelola.
                </p>
            </x-card>
        </div>
    </section>

    <section id="fitur" class="mt-6">
        <h2 class="mb-4 text-xl font-bold tracking-tight text-ink">Fitur Utama</h2>
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-card>
                <h3 class="mb-4 text-lg font-semibold text-ink">Informasi Lowongan</h3>
                <p class="text-ink-soft">Telusuri Lowongan magang yang tersedia melalui akun Mahasiswa Anda.</p>
            </x-card>
            <x-card>
                <h3 class="mb-4 text-lg font-semibold text-ink">Pengelolaan Mitra</h3>
                <p class="text-ink-soft">HR mengelola informasi Perusahaan dan mengajukan profil untuk diverifikasi.</p>
            </x-card>
            <x-card>
                <h3 class="mb-4 text-lg font-semibold text-ink">Pemantauan Lamaran</h3>
                <p class="text-ink-soft">Mahasiswa dan HR dapat mengikuti proses Lamaran sesuai perannya.</p>
            </x-card>
            <x-card>
                <h3 class="mb-4 text-lg font-semibold text-ink">Administrasi Portal</h3>
                <p class="text-ink-soft">Admin mengelola pengguna, memverifikasi Mitra, dan memoderasi Lowongan.</p>
            </x-card>
        </div>
    </section>

    <section class="mt-6">
        <h2 class="mb-4 text-xl font-bold tracking-tight text-ink">Alur Penggunaan</h2>
        <div class="grid gap-4 md:grid-cols-3">
            <x-card>
                <h3 class="mb-4 text-lg font-semibold text-ink">Mahasiswa</h3>
                <p class="text-ink-soft">Daftar sebagai Mahasiswa, cari Lowongan, lalu ajukan dan pantau Lamaran.</p>
            </x-card>
            <x-card>
                <h3 class="mb-4 text-lg font-semibold text-ink">HR/Mitra</h3>
                <p class="text-ink-soft">Daftar dengan informasi Perusahaan, lengkapi profil, lalu kelola Lowongan setelah verifikasi.</p>
            </x-card>
            <x-card>
                <h3 class="mb-4 text-lg font-semibold text-ink">Admin</h3>
                <p class="text-ink-soft">Verifikasi Mitra, moderasi Lowongan, dan kelola administrasi pengguna.</p>
            </x-card>
        </div>
    </section>

    <section class="mt-6 rounded-2xl border border-line bg-primary-dark p-5 text-on-primary sm:p-6">
        <h2 class="mb-4 text-xl font-bold tracking-tight">Mulai langkah Anda hari ini</h2>
        <p class="mb-6 max-w-2xl text-on-primary/80">
            Buat akun untuk mengakses layanan Portal Magang Jurusan sesuai peran Anda.
        </p>
        <div class="flex flex-wrap gap-3">
            <x-button href="{{ route('register') }}">Daftar</x-button>
            <x-button href="{{ route('login') }}" variant="secondary">Login</x-button>
        </div>
    </section>

    <section class="mt-6 border-t border-line" aria-label="Informasi dan navigasi portal">
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <h2 class="mb-4 text-lg font-semibold text-ink">Portal Magang Jurusan</h2>
                <p class="text-sm text-ink-soft">WONG MAJU membantu menghubungkan Mahasiswa dan Perusahaan melalui informasi magang.</p>
            </div>
            <nav aria-label="Navigasi footer" class="flex flex-wrap items-start gap-4 text-sm font-semibold">
                <a href="{{ route('home') }}" class="text-ink-soft hover:text-primary">Beranda</a>
                <a href="#tentang" class="text-ink-soft hover:text-primary">Tentang</a>
                <a href="#fitur" class="text-ink-soft hover:text-primary">Fitur</a>
                <a href="{{ route('login') }}" class="text-ink-soft hover:text-primary">Login</a>
                <a href="{{ route('register') }}" class="text-ink-soft hover:text-primary">Daftar</a>
            </nav>
        </div>
    </section>
@endsection
