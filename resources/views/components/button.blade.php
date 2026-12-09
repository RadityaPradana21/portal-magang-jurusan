{{-- <x-button type="submit">Simpan</x-button>
     <x-button href="{{ route('lowongan.index') }}">Lihat lowongan</x-button>   (href => tampil sebagai tautan)
     variant: primary | secondary | danger --}}
@props(['variant' => 'primary', 'type' => 'button', 'href' => null])
@php
    $variants = [
        'primary'   => 'bg-primary text-on-primary hover:bg-primary-dark',
        'secondary' => 'bg-surface text-ink border border-line hover:bg-muted',
        'danger'    => 'bg-danger text-on-primary hover:opacity-90',
    ];
    $variantClass = $variants[$variant] ?? $variants['primary'];
    $base = 'inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 '.$variantClass;
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $base]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $base]) }}>{{ $slot }}</button>
@endif
