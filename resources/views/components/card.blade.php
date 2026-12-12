{{-- <x-card title="Profil perusahaan"> ...isi... </x-card> --}}
@props(['title' => null])
<section {{ $attributes->merge(['class' => 'rounded-2xl border border-line bg-surface p-5 shadow-sm sm:p-6']) }}>
    @if ($title)
        <h2 class="mb-4 text-lg font-bold tracking-tight text-ink">{{ $title }}</h2>
    @endif
    {{ $slot }}
</section>
