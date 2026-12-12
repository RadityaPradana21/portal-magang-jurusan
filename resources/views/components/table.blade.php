{{-- <x-table :heads="['Judul', 'Status', '']"> <tr>...</tr> </x-table>
     Tubuh tabel (<tr><td>) diisi lewat slot. Tabel lebar bisa digulir ke samping di layar kecil. --}}
@props(['heads' => []])
<div class="overflow-x-auto rounded-2xl border border-line bg-surface shadow-sm">
    <table {{ $attributes->merge(['class' => 'min-w-full divide-y divide-line text-left text-sm']) }}>
        <thead class="bg-muted/80 text-xs uppercase tracking-wide text-ink-soft">
            <tr>
                @foreach ($heads as $head)
                    <th scope="col" class="whitespace-nowrap px-4 py-3 font-bold">{{ $head }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-line text-ink [&_td]:px-4 [&_td]:py-4">
            {{ $slot }}
        </tbody>
    </table>
</div>
