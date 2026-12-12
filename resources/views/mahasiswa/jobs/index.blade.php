@extends('layouts.app')

@section('title', 'Cari Lowongan')
@section('heading', 'Cari Lowongan')

@section('content')
    <p class="mb-6 max-w-3xl text-sm leading-6 text-ink-soft">Temukan Lowongan magang dan kerja yang sesuai dengan minat serta rencana karier Anda.</p>

    <x-card class="mb-6 border-primary/10 shadow-md shadow-primary-dark/5">
        <form method="GET" action="{{ route('mahasiswa.lowongan.index') }}" class="grid gap-4 sm:grid-cols-[minmax(0,1fr)_minmax(12rem,0.65fr)_auto] sm:items-end">
            <x-input name="q" label="Kata kunci" :value="$search" placeholder="Cari nama Lowongan atau lokasi" />
            <x-select name="type" label="Jenis Lowongan" :options="['' => 'Semua jenis', 'magang' => 'Magang', 'kerja' => 'Kerja']" :selected="$type" />
            <x-button type="submit" class="w-full sm:w-auto">Cari Lowongan</x-button>
        </form>
    </x-card>

    @if ($jobs->isEmpty())
        <x-card class="py-10 text-center sm:py-12">
            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-muted text-xl font-bold text-ink-soft">?</span>
            <h2 class="mt-4 text-lg font-bold text-ink">Belum ada Lowongan yang cocok</h2>
            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-ink-soft">Coba ubah kata kunci atau filter jenis Lowongan untuk melihat hasil lainnya.</p>
            @if ($search || $type)
                <x-button href="{{ route('mahasiswa.lowongan.index') }}" variant="secondary" class="mt-5">Hapus filter</x-button>
            @endif
        </x-card>
    @else
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-lg font-bold text-ink">Peluang untuk Anda</h2>
            <p class="text-sm text-ink-soft">{{ $jobs->total() }} Lowongan tersedia</p>
        </div>
        <div class="grid gap-4 lg:grid-cols-2">
            @foreach ($jobs as $job)
                <x-card class="flex h-full flex-col justify-between transition-shadow hover:shadow-md">
                    <div>
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <h3 class="min-w-0 flex-1 text-lg font-bold leading-snug text-ink">{{ $job->title }}</h3>
                            <x-badge>{{ ucfirst($job->type) }}</x-badge>
                        </div>
                        <p class="mt-2 font-medium text-ink-soft">{{ $job->company->name }}</p>
                        <div class="mt-5 flex flex-wrap gap-x-6 gap-y-2 border-t border-line pt-4 text-sm text-ink-soft">
                            <p><span class="font-semibold text-ink">Batas lamaran:</span> {{ $job->deadline?->format('d/m/Y') ?? 'Tidak ditentukan' }}</p>
                            @if ($job->location)
                                <p><span class="font-semibold text-ink">Lokasi:</span> {{ $job->location }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="mt-5 flex justify-end">
                        <x-button href="{{ route('mahasiswa.lowongan.show', $job) }}" variant="secondary">Lihat Lowongan</x-button>
                    </div>
                </x-card>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $jobs->links() }}
        </div>
    @endif
@endsection
