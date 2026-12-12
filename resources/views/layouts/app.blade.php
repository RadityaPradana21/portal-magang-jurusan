{{-- Layout utama untuk halaman biasa. Pemakaian:
     @extends('layouts.app')
     @section('title', 'Judul tab')
     @section('heading', 'Judul di halaman')     (opsional)
     @section('content') ... @endsection --}}
<!DOCTYPE html>
<html lang="id" class="h-full bg-muted">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F4F7FC">
    <title>@yield('title', 'Beranda') | WONG MAJU</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col bg-muted font-sans text-ink antialiased">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-50 focus:rounded-lg focus:bg-surface focus:px-4 focus:py-3 focus:text-primary focus:shadow-lg">Lewati ke konten</a>

    @include('layouts.partials.navbar')

    <main id="konten" class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
        @include('layouts.partials.flash')

        @hasSection('heading')
            <h1 class="mb-6 text-2xl font-bold tracking-tight text-ink sm:text-3xl">@yield('heading')</h1>
        @endif

        @yield('content')
    </main>

    <footer class="mt-8 border-t border-line bg-surface">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-6 text-sm text-ink-soft sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="font-bold tracking-wide text-ink">WONG MAJU</a>
            <p>LOWONGAN MAGANG <span class="px-1 text-line">·</span> &copy; {{ date('Y') }}</p>
        </div>
    </footer>
</body>
</html>
