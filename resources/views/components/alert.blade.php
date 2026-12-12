{{-- <x-alert type="success">Lowongan disimpan.</x-alert>   type: success | error | info --}}
@props(['type' => 'info'])
@php
    $types = [
        'success' => 'border-success/20 bg-success/10 text-success',
        'error'   => 'border-danger/20 bg-danger/10 text-danger',
        'info'    => 'border-primary/20 bg-primary/5 text-ink',
    ];
    $typeClass = $types[$type] ?? $types['info'];
@endphp
<div role="{{ $type === 'error' ? 'alert' : 'status' }}" {{ $attributes->merge(['class' => 'rounded-xl border px-4 py-3 text-sm font-medium '.$typeClass]) }}>
    {{ $slot }}
</div>
