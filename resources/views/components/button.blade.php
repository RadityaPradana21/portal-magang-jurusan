{{-- <x-button type="submit">Simpan</x-button>
     <x-button href="{{ route('lowongan.index') }}">Lihat lowongan</x-button>   (href => tampil sebagai tautan)
     variant: primary | secondary | danger --}}
@props(['variant' => 'primary', 'type' => 'button', 'href' => null])
@php
    $variants = [
        'primary'   => 'bg-primary text-on-primary shadow-sm hover:bg-primary-dark',
        'secondary' => 'border border-line bg-surface text-ink shadow-sm hover:bg-muted',
        'danger'    => 'bg-danger text-on-primary shadow-sm hover:opacity-90',
    ];
    $variantClass = $variants[$variant] ?? $variants['primary'];
    $base = 'inline-flex min-h-10 items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-60 '.$variantClass;
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $base]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $base]) }}>{{ $slot }}</button>
@endif
