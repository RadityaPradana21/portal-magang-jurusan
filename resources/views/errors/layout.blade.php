{{-- Dasar semua halaman galat. Sengaja TIDAK memakai sesi, database, atau data pengguna (halaman ini harus tetap tampil
     saat database mati) dan TIDAK menampilkan pesan teknis pengecualian. --}}
<!DOCTYPE html>
<html lang="id" class="h-full bg-muted">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') @yield('title') | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full items-center justify-center bg-muted px-4 font-sans text-ink antialiased">
    <main class="w-full max-w-md rounded-lg border border-line bg-surface p-8 text-center shadow-sm">
        <p class="text-5xl font-semibold text-primary">@yield('code')</p>
        <h1 class="mt-4 text-xl font-semibold text-ink">@yield('title')</h1>
        <p class="mt-2 text-ink-soft">@yield('message')</p>
        <div class="mt-6">
            <x-button href="{{ url('/') }}">Kembali ke beranda</x-button>
        </div>
    </main>
</body>
</html>
