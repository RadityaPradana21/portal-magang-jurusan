{{-- <x-select name="type" label="Jenis" :options="['magang' => 'Magang', 'kerja' => 'Kerja']" :selected="old('type')" /> --}}
@props(['name', 'label' => null, 'options' => [], 'selected' => null])
<div class="space-y-2">
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-semibold text-ink">{{ $label }}</label>
    @endif
    <select id="{{ $name }}" name="{{ $name }}"
        {{ $attributes->merge(['class' => 'block w-full rounded-lg border border-line bg-surface px-3 py-2.5 text-sm text-ink shadow-sm transition focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20']) }}>
        @foreach ($options as $value => $text)
            <option value="{{ $value }}" @selected((string) $value === (string) $selected)>{{ $text }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="text-sm font-medium text-danger">{{ $message }}</p>
    @enderror
</div>
