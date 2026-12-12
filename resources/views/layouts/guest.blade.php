{{-- Layout untuk halaman tamu yang berdiri sendiri (login, daftar, lupa password). Pemakaian sama seperti layouts.app. --}}
<!DOCTYPE html>
<html lang="id" class="h-full bg-muted">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F4F7FC">
    <title>@yield('title', 'Masuk') | WONG MAJU</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col items-center justify-center bg-muted px-4 py-10 font-sans text-ink antialiased">
    <div class="mb-8 flex w-full max-w-lg items-end justify-between gap-4">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center" aria-label="WONG MAJU, beranda">
            <img
                src="{{ asset('images/brand/wong-maju-logo-light.png') }}"
                data-theme-logo
                data-light-src="{{ asset('images/brand/wong-maju-logo-light.png') }}"
                data-dark-src="{{ asset('images/brand/wong-maju-logo-dark.png') }}"
                alt="WONG MAJU - Lowongan Magang Jurusan"
                class="block h-9 w-auto max-w-[180px] object-contain sm:h-11 sm:max-w-[220px]"
            >
        </a>
        <x-select
            name="theme"
            label="Tema"
            :options="['light' => 'Terang', 'dark' => 'Gelap']"
            selected="light"
            data-theme-select
            class="w-28"
        />
    </div>

    <div class="w-full max-w-lg">
        @include('layouts.partials.flash')

        @hasSection('heading')
            <h1 class="mb-5 text-2xl font-bold tracking-tight text-ink">@yield('heading')</h1>
        @endif

        @yield('content')
    </div>

    <p class="mt-6 text-sm text-ink-soft"><a href="{{ route('home') }}" class="font-medium text-primary hover:underline">Kembali ke beranda</a></p>
</body>
</html>
