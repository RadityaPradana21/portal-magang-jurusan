{{-- Satu kartu lowongan. Butuh $job (baris dari PublicController): id, title, type, location, deadline, company_name. --}}
@php
    $deadline = $job->deadline
        ? \Illuminate\Support\Carbon::parse($job->deadline)->locale('id')->translatedFormat('d F Y')
        : null;
@endphp
<x-card>
    <div class="flex flex-wrap items-start justify-between gap-2">
        <div>
            <h3 class="text-lg font-semibold text-ink">
                <a href="{{ route('lowongan.show', $job->id) }}" class="text-primary hover:underline">{{ $job->title }}</a>
            </h3>
            <p class="text-sm text-ink-soft">{{ $job->company_name }}@if ($job->location) &middot; {{ $job->location }}@endif</p>
        </div>
        <x-badge :tone="$job->type === 'magang' ? 'success' : 'neutral'">{{ ucfirst($job->type) }}</x-badge>
    </div>
    @if ($deadline)
        <p class="mt-3 text-sm text-ink-soft">Batas pendaftaran: {{ $deadline }}</p>
    @endif
</x-card>
