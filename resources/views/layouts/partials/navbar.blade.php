@php
    $user = auth()->user();
    $items = config('navigation.'.($user->role ?? 'guest'), config('navigation.guest', []));
    $router = \Illuminate\Support\Facades\Route::class;
@endphp
<header class="border-b border-line bg-surface">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-2 px-4 py-3">
        <a href="{{ route('home') }}" class="text-lg font-semibold text-primary">{{ config('app.name') }}</a>

        <x-button variant="secondary" class="md:hidden" data-nav-toggle="site-nav" aria-expanded="false" aria-controls="site-nav">Menu</x-button>

        <nav id="site-nav" aria-label="Menu utama" class="hidden w-full flex-col gap-1 pt-3 md:flex md:w-auto md:flex-row md:items-center md:gap-2 md:pt-0">
            @foreach ($items as $item)
                @continue(! $router::has($item['route']))
                @php $active = request()->routeIs($item['match'] ?? $item['route']); @endphp
                <a href="{{ route($item['route']) }}" @if ($active) aria-current="page" @endif
                    @class([
                        'rounded-md px-3 py-2 text-sm font-medium',
                        'bg-muted text-primary' => $active,
                        'text-ink-soft hover:bg-muted hover:text-ink' => ! $active,
                    ])>{{ $item['label'] }}</a>
            @endforeach

            @if ($user)
                @if ($router::has('profile.edit'))
                    <a href="{{ route('profile.edit') }}" class="rounded-md px-3 py-2 text-sm font-medium text-ink-soft hover:bg-muted hover:text-ink">Akun</a>
                @endif
                <span class="px-2 text-sm text-ink-soft">{{ $user->name }} <x-badge>{{ $user->role }}</x-badge></span>
                @if ($router::has('logout'))
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-button variant="secondary" type="submit">Keluar</x-button>
                    </form>
                @endif
            @endif
        </nav>
    </div>
</header>
