{{-- <x-input name="email" label="Email" type="email" :value="old('email')" required />
     Label dan pesan galat validasi sudah termasuk. Jangan mengisi :value untuk type="password". --}}
@props(['name', 'label' => null, 'type' => 'text'])
@php
    $inputClass = $type === 'checkbox'
        ? 'h-4 w-4 rounded border-line text-primary focus:ring-2 focus:ring-primary'
        : 'block w-full rounded-lg border border-line bg-surface px-3 py-2.5 text-sm text-ink shadow-sm transition placeholder:text-ink-soft/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20';
@endphp
<div class="space-y-2">
    @if ($type === 'checkbox')
        <label for="{{ $name }}" class="flex cursor-pointer items-start gap-3 text-sm leading-6 text-ink">
            <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
                {{ $attributes->merge(['class' => $inputClass]) }}>
            <span>{{ $label }}</span>
        </label>
    @else
        @if ($label)
            <label for="{{ $name }}" class="block text-sm font-semibold text-ink">{{ $label }}</label>
        @endif
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
            {{ $attributes->merge(['class' => $inputClass]) }}>
    @endif
    @error($name)
        <p class="text-sm font-medium text-danger">{{ $message }}</p>
    @enderror
</div>
