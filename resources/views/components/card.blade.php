{{-- <x-card title="Profil perusahaan"> ...isi... </x-card> --}}
@props(['title' => null])
<section {{ $attributes->merge(['class' => 'rounded-lg border border-line bg-surface p-6 shadow-sm']) }}>
    @if ($title)
        <h2 class="mb-4 text-lg font-semibold text-ink">{{ $title }}</h2>
    @endif
    {{ $slot }}
</section>
