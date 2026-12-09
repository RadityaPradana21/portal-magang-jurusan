{{-- Layout untuk halaman tamu yang berdiri sendiri (login, daftar, lupa password). Pemakaian sama seperti layouts.app. --}}
<!DOCTYPE html>
<html lang="id" class="h-full bg-muted">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Masuk') | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col items-center justify-center bg-muted px-4 py-10 font-sans text-ink antialiased">
    <a href="{{ url('/') }}" class="mb-6 text-xl font-semibold text-primary">{{ config('app.name') }}</a>

    <div class="w-full max-w-md">
        @include('layouts.partials.flash')

        @hasSection('heading')
            <h1 class="mb-4 text-xl font-semibold text-ink">@yield('heading')</h1>
        @endif

        @yield('content')
    </div>

    <p class="mt-6 text-sm text-ink-soft"><a href="{{ url('/') }}" class="text-primary hover:underline">Kembali ke beranda</a></p>
</body>
</html>
