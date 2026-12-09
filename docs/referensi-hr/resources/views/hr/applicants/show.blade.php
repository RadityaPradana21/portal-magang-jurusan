@extends('layouts.hr')

@section('title', 'Detail Pelamar')
@section('page-heading', 'Detail Pelamar')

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
        $cvUrl = route('hr.applicants.cv', $application);
    @endphp

    <div class="mb-6">
        <a href="{{ route('hr.applicants.index') }}" class="text-sm font-semibold text-blue-800 hover:text-blue-950">← Kembali ke daftar pelamar</a>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1fr_360px]">
        <div class="space-y-6">
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm font-medium text-blue-800">{{ $application->vacancy->title }}</p>
                        <h2 class="mt-1 text-2xl font-bold text-slate-900">{{ $application->user->name }}</h2>
                        <p class="mt-1 text-sm text-slate-500">Melamar {{ $application->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <span class="{{ $statusColors[$application->status] ?? 'bg-slate-100 text-slate-700' }} w-fit rounded-full px-3 py-1.5 text-xs font-semibold">
                        {{ $statusLabels[$application->status] ?? $application->status }}
                    </span>
                </div>

                <dl class="mt-6 grid gap-5 border-t border-slate-100 pt-6 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">NIM</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $application->user->nim ?? 'Belum tersedia' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email</dt>
                        <dd class="mt-1 break-all text-sm text-slate-900">{{ $application->user->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Posisi</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $application->vacancy->title }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal melamar</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $application->created_at->format('d M Y') }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="font-semibold text-slate-900">Surat lamaran</h3>
                <div class="mt-4 whitespace-pre-line rounded-xl bg-slate-50 p-4 text-sm leading-7 text-slate-700">{{ $application->cover_letter ?: 'Mahasiswa tidak menyertakan surat lamaran.' }}</div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="font-semibold text-slate-900">Curriculum Vitae</h3>
                        <p class="mt-1 text-sm text-slate-500">Dokumen CV pelamar dalam format PDF.</p>
                    </div>
                    <a href="{{ $cvUrl }}?download=1" class="rounded-xl border border-blue-200 px-4 py-2.5 text-sm font-semibold text-blue-900 hover:bg-blue-50">Unduh CV PDF</a>
                </div>
                <iframe src="{{ $cvUrl }}" title="Pratinjau CV PDF" class="mt-5 h-[600px] w-full rounded-xl border border-slate-200 bg-slate-50">
                    Browser Anda tidak mendukung pratinjau PDF.
                </iframe>
            </section>
        </div>

        <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="font-semibold text-slate-900">Tinjau lamaran</h3>
            <p class="mt-1 text-sm text-slate-500">Perbarui status dan catatan internal HR.</p>

            <form action="{{ route('hr.applicants.update-status', $application) }}" method="POST" class="mt-5 space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label for="status" class="mb-2 block text-sm font-medium text-slate-700">Status lamaran</label>
                    <select id="status" name="status" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-3 text-sm outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100">
                        @foreach ($statusLabels as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $application->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    @if (in_array($application->status, ['accepted', 'rejected'], true))
                        <p class="mt-2 text-xs text-amber-700">Status final tidak dapat diubah ke status lain.</p>
                    @endif
                </div>

                <div>
                    <label for="hr_notes" class="mb-2 block text-sm font-medium text-slate-700">Catatan HR</label>
                    <textarea id="hr_notes" name="hr_notes" rows="6" maxlength="5000" placeholder="Catatan internal untuk tim HR..."
                              class="w-full rounded-xl border border-slate-300 px-3 py-3 text-sm outline-none focus:border-blue-700 focus:ring-4 focus:ring-blue-100">{{ old('hr_notes', $application->hr_notes) }}</textarea>
                    @error('hr_notes') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="w-full rounded-xl bg-blue-900 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-950 focus:outline-none focus:ring-4 focus:ring-blue-200">Simpan Penilaian</button>
            </form>

            <form action="{{ route('hr.applicants.destroy', $application) }}" method="POST" class="mt-4 border-t border-slate-100 pt-4" onsubmit="return confirm('Yakin ingin menghapus lamaran ini? Tindakan ini tidak dapat dibatalkan.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full rounded-xl border border-red-200 px-4 py-3 text-sm font-semibold text-red-700 hover:bg-red-50">Hapus Lamaran</button>
            </form>
        </aside>
    </div>
@endsection
