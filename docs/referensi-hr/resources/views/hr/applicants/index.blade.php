@extends('layouts.hr')

@section('title', 'Daftar Pelamar')
@section('page-heading', 'Daftar Pelamar')

@section('content')
    @php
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

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-5">
            <h2 class="font-semibold text-slate-900">Pelamar masuk</h2>
            <p class="mt-1 text-sm text-slate-500">Daftar lamaran pada semua lowongan perusahaan Anda.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Mahasiswa</th>
                        <th class="px-5 py-3 font-semibold">Posisi dilamar</th>
                        <th class="px-5 py-3 font-semibold">Tanggal melamar</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($applicants as $application)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="font-semibold text-slate-900">{{ $application->user->name }}</p>
                                <p class="mt-1 text-xs text-slate-500">NIM: {{ $application->user->nim ?? 'Belum tersedia' }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-700">{{ $application->vacancy->title }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $application->created_at->format('d M Y') }}</td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="{{ $statusColors[$application->status] ?? 'bg-slate-100 text-slate-700' }} rounded-full px-3 py-1 text-xs font-semibold">
                                    {{ $statusLabels[$application->status] ?? $application->status }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <a href="{{ route('hr.applicants.show', $application) }}" class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-900 hover:bg-blue-100">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-slate-500">Belum ada pelamar untuk lowongan perusahaan Anda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($applicants->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">{{ $applicants->links() }}</div>
        @endif
    </section>
@endsection
