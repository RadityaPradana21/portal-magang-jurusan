{{-- <x-select name="type" label="Jenis" :options="['magang' => 'Magang', 'kerja' => 'Kerja']" :selected="old('type')" /> --}}
@props(['name', 'label' => null, 'options' => [], 'selected' => null])
<div class="space-y-1">
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-ink">{{ $label }}</label>
    @endif
    <select id="{{ $name }}" name="{{ $name }}"
        {{ $attributes->merge(['class' => 'block w-full rounded-md border border-line bg-surface px-3 py-2 text-sm text-ink focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary']) }}>
        @foreach ($options as $value => $text)
            <option value="{{ $value }}" @selected((string) $value === (string) $selected)>{{ $text }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="text-sm text-danger">{{ $message }}</p>
    @enderror
</div>
