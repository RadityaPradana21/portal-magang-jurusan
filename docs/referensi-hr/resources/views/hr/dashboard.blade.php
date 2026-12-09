@extends('layouts.hr')

@section('title', 'Dasbor HR')
@section('page-heading', 'Dasbor HR')

@section('content')
    @php
        $cards = [
            ['label' => 'Lowongan Aktif', 'value' => $stats['vacancies_active'], 'detail' => 'lowongan sedang dibuka', 'color' => 'bg-blue-50 text-blue-800'],
            ['label' => 'Total Pelamar', 'value' => $stats['applicants_total'], 'detail' => 'lamaran masuk', 'color' => 'bg-indigo-50 text-indigo-800'],
            ['label' => 'Tahap Wawancara', 'value' => $stats['interview_total'], 'detail' => 'pelamar dijadwalkan', 'color' => 'bg-amber-50 text-amber-800'],
            ['label' => 'Diterima', 'value' => $stats['accepted_total'], 'detail' => 'pelamar diterima', 'color' => 'bg-emerald-50 text-emerald-800'],
        ];
        $statusLabels = [
            'submitted' => 'Dikirim',
            'reviewed' => 'Ditinjau',
            'interview' => 'Wawancara',
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak',
        ];
        $statusColors = [
            'submitted' => 'bg-slate-100 text-slate-700',
            'reviewed' => 'bg-blue-100 text-blue-800',
            'interview' => 'bg-amber-100 text-amber-800',
            'accepted' => 'bg-emerald-100 text-emerald-800',
            'rejected' => 'bg-red-100 text-red-800',
        ];
    @endphp

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as $card)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                        <p class="mt-3 text-3xl font-bold text-slate-900">{{ $card['value'] }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $card['detail'] }}</p>
                    </div>
                    <span class="{{ $card['color'] }} rounded-xl px-3 py-2 text-xs font-semibold">HR</span>
                </div>
            </article>
        @endforeach
    </section>

    <section class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-slate-900">Pelamar Terbaru</h2>
                <p class="mt-1 text-sm text-slate-500">Lima lamaran terakhir untuk perusahaan Anda.</p>
            </div>
            <a href="{{ route('hr.applicants.index') }}" class="text-sm font-semibold text-blue-800 hover:text-blue-950">Lihat semua pelamar</a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Mahasiswa</th>
                        <th class="px-5 py-3 font-semibold">Posisi</th>
                        <th class="px-5 py-3 font-semibold">Tanggal</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($latestApplicants as $application)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="font-medium text-slate-900">{{ $application->user->name }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $application->user->nim ?? 'NIM belum tersedia' }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-700">{{ $application->vacancy->title }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $application->created_at->format('d M Y') }}</td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="{{ $statusColors[$application->status] ?? 'bg-slate-100 text-slate-700' }} rounded-full px-3 py-1 text-xs font-semibold">
                                    {{ $statusLabels[$application->status] ?? $application->status }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <a href="{{ route('hr.applicants.show', $application) }}" class="font-semibold text-blue-800 hover:text-blue-950">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-slate-500">Belum ada lamaran yang masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
