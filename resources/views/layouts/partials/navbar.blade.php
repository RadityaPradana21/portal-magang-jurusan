@php
    $user = auth()->user();
    $items = config('navigation.'.($user->role ?? 'guest'), config('navigation.guest', []));
    $router = \Illuminate\Support\Facades\Route::class;
    $companyVerificationStatus = $user?->role === 'hr'
        ? $user->company?->getAttribute('verification_status')
        : null;

    if (! $user && request()->routeIs('home')) {
        $items = [
            ['label' => 'Beranda', 'route' => 'home'],
            ['label' => 'Tentang', 'href' => '#tentang'],
            ['label' => 'Fitur', 'href' => '#fitur'],
            ['label' => 'Login', 'route' => 'login'],
            ['label' => 'Daftar', 'route' => 'register'],
        ];
    }

    if ($user?->role === 'hr' && $companyVerificationStatus !== 'verified') {
        $items = array_values(array_filter(
            $items,
            fn (array $item): bool => $item['route'] !== 'hr.lowongan.index',
        ));
    }

    if ($companyVerificationStatus === 'pending') {
        $items = array_values(array_filter(
            $items,
            fn (array $item): bool => $item['route'] !== 'hr.perusahaan.edit',
        ));
    }
@endphp
<header class="sticky top-0 z-40 border-b border-line bg-primary-dark/95 shadow-sm backdrop-blur">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
        <a href="{{ url('/') }}"
           class="flex shrink-0 items-center"
           aria-label="WONG MAJU">
            <img
                src="{{ asset('images/brand/wong-maju-logo-dark.png') }}"
                alt="WONG MAJU - Lowongan Magang Jurusan"
                class="block h-9 w-auto max-w-[180px] object-contain sm:h-11 sm:max-w-[220px]"
            >
        </a>

        <x-button variant="secondary" class="md:hidden" data-nav-toggle="site-nav" aria-expanded="false" aria-controls="site-nav" aria-label="Buka menu navigasi">Menu</x-button>

        <nav id="site-nav" aria-label="Menu utama" class="hidden w-full flex-col gap-2 border-t border-line pt-3 md:flex md:w-auto md:flex-row md:items-center md:gap-1 md:border-0 md:pt-0">
            @foreach ($items as $item)
                @continue(! isset($item['href']) && ! $router::has($item['route']))
                @php $active = isset($item['route']) && request()->routeIs($item['match'] ?? $item['route']); @endphp
                <a href="{{ $item['href'] ?? route($item['route']) }}" @if ($active) aria-current="page" @endif
                    @class([
                        'rounded-lg px-3 py-2 text-sm font-semibold transition-colors',
                        'bg-primary text-on-primary' => $active,
                        'text-on-primary/80 hover:bg-surface/10 hover:text-on-primary' => ! $active,
                    ])>{{ $item['label'] }}</a>
            @endforeach

            <x-select
                name="theme"
                label="Tema"
                :options="['light' => 'Terang', 'dark' => 'Gelap']"
                selected="light"
                data-theme-select
                class="md:w-32"
            />

            @if ($user)
                @if ($router::has('profile.edit'))
                    <a href="{{ route('profile.edit') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-on-primary/80 transition-colors hover:bg-surface/10 hover:text-on-primary">Akun</a>
                @endif
                <div class="flex items-center gap-2 border-t border-line pt-2 md:ml-2 md:border-l md:border-t-0 md:pl-3 md:pt-0">
                    <span class="max-w-36 truncate text-sm font-medium text-on-primary" title="{{ $user->name }}">{{ $user->name }}</span>
                    <x-badge tone="neutral">{{ ucfirst($user->role) }}</x-badge>
                </div>
                @if ($router::has('logout'))
                    <form method="POST" action="{{ route('logout') }}" class="md:ml-1">
                        @csrf
                        <x-button variant="secondary" type="submit" class="w-full md:w-auto">Keluar</x-button>
                    </form>
                @endif
            @endif
        </nav>
    </div>
</header>
