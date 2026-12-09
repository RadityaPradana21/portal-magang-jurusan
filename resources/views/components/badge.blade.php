{{-- <x-badge tone="success">Diterima</x-badge>   tone: neutral | success | warning | danger --}}
@props(['tone' => 'neutral'])
@php
    $tones = [
        'neutral' => 'border-line text-ink-soft',
        'success' => 'border-success text-success',
        'warning' => 'border-warning text-warning',
        'danger'  => 'border-danger text-danger',
    ];
    $toneClass = $tones[$tone] ?? $tones['neutral'];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full border bg-surface px-2.5 py-0.5 text-xs font-medium '.$toneClass]) }}>{{ $slot }}</span>
