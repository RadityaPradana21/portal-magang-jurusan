@extends('layouts.app')

@section('title', 'Dasbor Admin')
@section('heading', 'Dasbor Admin')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($stats as $label => $value)
            <x-card>
                <p class="text-sm text-ink-soft">{{ $label }}</p>
                <p class="mt-1 text-3xl font-semibold text-ink">{{ $value }}</p>
            </x-card>
        @endforeach
    </div>

    <div class="mt-6 flex flex-wrap gap-3">
        <x-button href="{{ route('admin.access-review.index', ['month' => now()->format('Y-m')]) }}" variant="secondary">Review akses bulanan</x-button>
        <x-button href="{{ route('admin.audit.index') }}" variant="secondary">Lihat audit log</x-button>
    </div>

    <section class="mt-8">
        <h2 class="mb-4 text-xl font-semibold text-ink">Mitra menunggu verifikasi</h2>
        @if ($pendingCompanies->isEmpty())
            <x-card><p class="text-ink-soft">Tidak ada Mitra yang menunggu verifikasi.</p></x-card>
        @else
            <x-table :heads="['Perusahaan', 'Perwakilan HR', 'Tindakan']">
                @foreach ($pendingCompanies as $company)
                    <tr>
                        <td>{{ $company->name }}</td>
                        <td>{{ $company->hr_name ?? 'Tidak tersedia' }}</td>
                        <td><x-button href="{{ route('admin.mitra.index', ['status' => 'pending']) }}" variant="secondary">Tinjau Mitra</x-button></td>
                    </tr>
                @endforeach
            </x-table>
        @endif
    </section>

    <section class="mt-8">
        <h2 class="mb-4 text-xl font-semibold text-ink">Lowongan menunggu moderasi</h2>
        @if ($pendingJobs->isEmpty())
            <x-card><p class="text-ink-soft">Tidak ada Lowongan yang menunggu moderasi.</p></x-card>
        @else
            <x-table :heads="['Lowongan', 'Perusahaan', 'Tindakan']">
                @foreach ($pendingJobs as $job)
                    <tr>
                        <td>{{ $job->title }}</td>
                        <td>{{ $job->company_name ?? 'Tidak tersedia' }}</td>
                        <td><x-button href="{{ route('admin.lowongan.index', ['status' => 'pending_review']) }}" variant="secondary">Tinjau Lowongan</x-button></td>
                    </tr>
                @endforeach
            </x-table>
        @endif
    </section>
@endsection
