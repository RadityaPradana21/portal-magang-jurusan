{{-- <x-alert type="success">Lowongan disimpan.</x-alert>   type: success | error | info --}}
@props(['type' => 'info'])
@php
    $types = [
        'success' => 'border-success text-success',
        'error'   => 'border-danger text-danger',
        'info'    => 'border-line text-ink',
    ];
    $typeClass = $types[$type] ?? $types['info'];
@endphp
<div role="{{ $type === 'error' ? 'alert' : 'status' }}" {{ $attributes->merge(['class' => 'rounded-md border bg-surface px-4 py-3 text-sm '.$typeClass]) }}>
    {{ $slot }}
</div>
