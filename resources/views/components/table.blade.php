{{-- <x-table :heads="['Judul', 'Status', '']"> <tr>...</tr> </x-table>
     Tubuh tabel (<tr><td>) diisi lewat slot. Tabel lebar bisa digulir ke samping di layar kecil. --}}
@props(['heads' => []])
<div class="overflow-x-auto rounded-lg border border-line bg-surface">
    <table {{ $attributes->merge(['class' => 'min-w-full divide-y divide-line text-left text-sm']) }}>
        <thead class="bg-muted text-ink-soft">
            <tr>
                @foreach ($heads as $head)
                    <th scope="col" class="px-4 py-3 font-medium">{{ $head }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-line text-ink">
            {{ $slot }}
        </tbody>
    </table>
</div>
