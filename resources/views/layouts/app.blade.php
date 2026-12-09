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
    <title>@yield('title', 'Beranda') | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col bg-muted font-sans text-ink antialiased">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:rounded-md focus:bg-surface focus:px-3 focus:py-2 focus:text-primary">Lewati ke konten</a>

    @include('layouts.partials.navbar')

    <main id="konten" class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
        @include('layouts.partials.flash')

        @hasSection('heading')
            <h1 class="mb-6 text-2xl font-semibold text-ink">@yield('heading')</h1>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-line bg-surface">
        <div class="mx-auto max-w-6xl px-4 py-4 text-sm text-ink-soft">
            &copy; {{ date('Y') }} {{ config('app.name') }} &middot; Proyek Keamanan Sistem Informasi, UPN &ldquo;Veteran&rdquo; Jawa Timur
        </div>
    </footer>
</body>
</html>
