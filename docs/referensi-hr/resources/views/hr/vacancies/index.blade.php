@extends('layouts.hr')

@section('title', 'Daftar Lowongan')
@section('page-heading', 'Daftar Lowongan')

@section('content')
    @php
        $statusLabels = ['open' => 'Buka', 'closed' => 'Tutup'];
        $statusColors = ['open' => 'bg-emerald-100 text-emerald-800', 'closed' => 'bg-slate-100 text-slate-700'];
    @endphp

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-slate-900">Lowongan perusahaan</h2>
                <p class="mt-1 text-sm text-slate-500">Kelola informasi dan status publikasi lowongan.</p>
            </div>
            <a href="{{ route('hr.vacancies.create') }}" class="inline-flex items-center justify-center rounded-xl bg-blue-900 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-950">
                + Tambah Lowongan
            </a>
        </div>

        <form action="{{ route('hr.vacancies.index') }}" method="GET" class="grid gap-3 border-b border-slate-100 bg-slate-50 p-5 sm:grid-cols-[1fr_180px_auto]">
            <div>
                <label for="search" class="sr-only">Cari judul lowongan</label>
                <input id="search" name="search" type="search" value="{{ $search }}" maxlength="150" placeholder="Cari judul lowongan..."
                       class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
            </div>
            <div>
                <label for="status" class="sr-only">Filter status</label>
                <select id="status" name="status" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
                    <option value="all" @selected($statusFilter === 'all')>Semua status</option>
                    <option value="open" @selected($statusFilter === 'open')>Buka</option>
                    <option value="closed" @selected($statusFilter === 'closed')>Tutup</option>
                </select>
            </div>
            <button type="submit" class="rounded-xl border border-blue-200 bg-white px-5 py-2.5 text-sm font-semibold text-blue-900 hover:bg-blue-50">Filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-white text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Posisi</th>
                        <th class="px-5 py-3 font-semibold">Jenis / Lokasi</th>
                        <th class="px-5 py-3 font-semibold">Kuota</th>
                        <th class="px-5 py-3 font-semibold">Batas akhir</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($vacancies as $vacancy)
                        <tr class="hover:bg-slate-50">
                            <td class="min-w-56 px-5 py-4">
                                <p class="font-semibold text-slate-900">{{ $vacancy->title }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $vacancy->applications_count ?? $vacancy->applications()->count() }} pelamar</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                <span class="font-medium capitalize text-slate-800">{{ $vacancy->type }}</span>
                                <span class="block mt-1 text-xs">{{ $vacancy->location }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-700">{{ $vacancy->quota }} orang</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $vacancy->deadline->format('d M Y') }}</td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="{{ $statusColors[$vacancy->status] ?? 'bg-slate-100 text-slate-700' }} rounded-full px-3 py-1 text-xs font-semibold">
                                    {{ $statusLabels[$vacancy->status] ?? $vacancy->status }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('hr.vacancies.edit', $vacancy) }}" class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100">Edit</a>
                                    <form action="{{ route('hr.vacancies.toggle-status', $vacancy) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg border border-blue-200 px-3 py-2 text-xs font-semibold text-blue-800 hover:bg-blue-50">
                                            {{ $vacancy->status === 'open' ? 'Tutup' : 'Buka' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('hr.vacancies.destroy', $vacancy) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus lowongan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-500">Tidak ada lowongan yang sesuai dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($vacancies->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">{{ $vacancies->links() }}</div>
        @endif
    </section>
@endsection
