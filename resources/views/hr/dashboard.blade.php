@extends('layouts.app')

@section('title', 'Dasbor HR')
@section('heading', 'Dasbor HR/Mitra')

@section('content')
    @if (! $company)
        <x-alert type="info">Profil Perusahaan Anda belum tersedia. Lengkapi profil Perusahaan untuk mulai mengelola Lowongan.</x-alert>
        <div class="mt-6"><x-button href="{{ route('hr.perusahaan.edit') }}">Lengkapi profil Perusahaan</x-button></div>
    @elseif ($company->verification_status === 'pending')
        <x-alert type="info">Profil Perusahaan Anda sedang menunggu verifikasi Admin. Anda dapat mengelola Lowongan setelah verifikasi disetujui.</x-alert>
    @elseif ($company->verification_status === 'rejected')
        <x-alert type="error">Verifikasi Perusahaan ditolak. Ubah Profil Perusahaan untuk mengajukan verifikasi kembali.</x-alert>
        <div class="mt-6"><x-button href="{{ route('hr.perusahaan.edit') }}">Ubah Profil Perusahaan</x-button></div>
    @else
        <p class="mb-6 text-sm text-ink-soft">Selamat datang, {{ $company->name }}. Kelola Lowongan dan pantau Lamaran di WONG MAJU.</p>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($stats as $label => $value)
                <x-card>
                    <p class="text-sm text-ink-soft">{{ $label }}</p>
                    <p class="mt-1 text-3xl font-semibold text-ink">{{ $value }}</p>
                </x-card>
            @endforeach
        </div>
        <div class="mt-6 flex flex-wrap gap-3">
            <x-button href="{{ route('hr.lowongan.index') }}">Kelola Lowongan</x-button>
            <x-button href="{{ route('hr.perusahaan.edit') }}" variant="secondary">Profil Perusahaan</x-button>
        </div>

        <section class="mt-8">
            <h2 class="mb-4 text-xl font-semibold text-ink">Lowongan terbaru</h2>
            @if ($recentJobs->isEmpty())
                <x-card><p class="text-ink-soft">Anda belum memiliki Lowongan.</p></x-card>
            @else
                <x-table
                    :heads="['Lowongan', 'Status', 'Pelamar']"
                    class="w-full !min-w-[24rem] table-fixed [&_th:nth-child(1)]:w-[48%] [&_th:nth-child(2)]:w-[32%] [&_th:nth-child(3)]:w-1/5"
                >
                    @foreach ($recentJobs as $job)
                        <tr>
                            <td class="align-top wrap-anywhere">{{ $job->title }}</td>
                            <td class="align-top">
                                <x-badge class="max-w-full whitespace-normal wrap-anywhere">{{ $job->status }}</x-badge>
                            </td>
                            <td class="align-top">{{ $job->applications_count }}</td>
                        </tr>
                    @endforeach
                </x-table>
            @endif
        </section>
    @endif
@endsection
