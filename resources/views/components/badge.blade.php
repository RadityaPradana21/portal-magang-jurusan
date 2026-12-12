{{-- <x-badge tone="success">Diterima</x-badge>   tone: neutral | success | warning | danger --}}
@props(['tone' => 'neutral'])
@php
    $tones = [
        'neutral' => 'border-line bg-muted text-ink-soft',
        'success' => 'border-success/20 bg-success/10 text-success',
        'warning' => 'border-warning/20 bg-warning/10 text-warning',
        'danger'  => 'border-danger/20 bg-danger/10 text-danger',
    ];
    $toneClass = $tones[$tone] ?? $tones['neutral'];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full border px-2.5 py-1 text-xs font-semibold '.$toneClass]) }}>{{ $slot }}</span>
