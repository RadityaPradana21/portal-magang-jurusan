{{-- <x-textarea name="description" label="Deskripsi" rows="6">{{ old('description') }}</x-textarea> --}}
@props(['name', 'label' => null])
<div class="space-y-2">
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-semibold text-ink">{{ $label }}</label>
    @endif
    <textarea id="{{ $name }}" name="{{ $name }}"
        {{ $attributes->merge(['class' => 'block w-full rounded-lg border border-line bg-surface px-3 py-2.5 text-sm text-ink shadow-sm transition placeholder:text-ink-soft/70 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20']) }}>{{ $slot }}</textarea>
    @error($name)
        <p class="text-sm font-medium text-danger">{{ $message }}</p>
    @enderror
</div>
