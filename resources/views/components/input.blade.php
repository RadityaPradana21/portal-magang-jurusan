{{-- <x-input name="email" label="Email" type="email" :value="old('email')" required />
     Label dan pesan galat validasi sudah termasuk. Jangan mengisi :value untuk type="password". --}}
@props(['name', 'label' => null, 'type' => 'text'])
<div class="space-y-1">
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-ink">{{ $label }}</label>
    @endif
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
        {{ $attributes->merge(['class' => 'block w-full rounded-md border border-line bg-surface px-3 py-2 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary']) }}>
    @error($name)
        <p class="text-sm text-danger">{{ $message }}</p>
    @enderror
</div>
