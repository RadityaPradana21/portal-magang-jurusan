@extends('layouts.app')

@section('title', 'Lowongan')
@section('heading', 'Lowongan magang dan kerja')

@section('content')
    <x-card class="mb-6">
        <form method="GET" action="{{ route('lowongan.index') }}" class="grid gap-4 sm:grid-cols-3 sm:items-end">
            <x-input name="q" label="Cari judul, perusahaan, atau lokasi" :value="$q" maxlength="100" />
            <x-select name="type" label="Jenis" :options="['' => 'Semua jenis', 'magang' => 'Magang', 'kerja' => 'Kerja']" :selected="$type" />
            <div class="flex gap-2">
                <x-button type="submit">Cari</x-button>
                <x-button href="{{ route('lowongan.index') }}" variant="secondary">Atur ulang</x-button>
            </div>
        </form>
    </x-card>

    @if ($jobs->isEmpty())
        <x-card>
            <p class="text-ink-soft">Tidak ada lowongan yang cocok. Coba kata kunci lain atau atur ulang pencarian.</p>
        </x-card>
    @else
        <div class="grid gap-4">
            @foreach ($jobs as $job)
                @include('public.partials.job-card', ['job' => $job])
            @endforeach
        </div>

        <div class="mt-6">
            {{ $jobs->links() }}
        </div>
    @endif
@endsection
