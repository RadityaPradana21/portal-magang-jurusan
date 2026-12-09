{{-- <x-textarea name="description" label="Deskripsi" rows="6">{{ old('description') }}</x-textarea> --}}
@props(['name', 'label' => null])
<div class="space-y-1">
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-ink">{{ $label }}</label>
    @endif
    <textarea id="{{ $name }}" name="{{ $name }}"
        {{ $attributes->merge(['class' => 'block w-full rounded-md border border-line bg-surface px-3 py-2 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary']) }}>{{ $slot }}</textarea>
    @error($name)
        <p class="text-sm text-danger">{{ $message }}</p>
    @enderror
</div>
