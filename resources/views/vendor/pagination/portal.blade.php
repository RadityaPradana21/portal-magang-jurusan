{{-- Tampilan paginasi bertema portal. Dipasang sebagai bawaan lewat Paginator::defaultView() di AppServiceProvider. --}}
@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-between gap-3 text-sm">
        <p class="text-ink-soft">Menampilkan {{ $paginator->firstItem() }} sampai {{ $paginator->lastItem() }} dari {{ $paginator->total() }}</p>

        <ul class="flex flex-wrap items-center gap-1">
            @if ($paginator->onFirstPage())
                <li><span aria-disabled="true" class="rounded-md border border-line bg-muted px-3 py-2 text-ink-soft">Sebelumnya</span></li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded-md border border-line bg-surface px-3 py-2 text-ink hover:bg-muted">Sebelumnya</a></li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="hidden sm:block"><span class="px-2 text-ink-soft">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="hidden sm:block"><span aria-current="page" class="rounded-md border border-primary bg-primary px-3 py-2 text-on-primary">{{ $page }}</span></li>
                        @else
                            <li class="hidden sm:block"><a href="{{ $url }}" class="rounded-md border border-line bg-surface px-3 py-2 text-ink hover:bg-muted" aria-label="Ke halaman {{ $page }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded-md border border-line bg-surface px-3 py-2 text-ink hover:bg-muted">Berikutnya</a></li>
            @else
                <li><span aria-disabled="true" class="rounded-md border border-line bg-muted px-3 py-2 text-ink-soft">Berikutnya</span></li>
            @endif
        </ul>
    </nav>
@endif
