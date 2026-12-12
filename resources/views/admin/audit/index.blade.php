@extends('layouts.app')

@section('title', 'Audit Log')
@section('heading', 'Audit Log')

@section('content')
    <x-card>
        <form method="GET" action="{{ route('admin.audit.index') }}" class="grid gap-4 sm:grid-cols-4">
            <x-input name="from" label="Dari tanggal" type="date" :value="$filters['from'] ?? ''" />
            <x-input name="to" label="Sampai tanggal" type="date" :value="$filters['to'] ?? ''" />
            <x-input name="action" label="Aksi" maxlength="60" :value="$filters['action'] ?? ''" />
            <x-input name="user_id" label="ID pengguna" type="number" min="1" :value="$filters['user_id'] ?? ''" />
            <div class="sm:col-span-4"><x-button type="submit">Cari</x-button></div>
        </form>
    </x-card>

    <div class="mt-6">
        @if ($logs->isEmpty())
            <x-card><p class="text-ink-soft">Belum ada catatan audit yang sesuai.</p></x-card>
        @else
            <x-table :heads="['Waktu', 'Aktor', 'Aksi', 'Entitas']">
                @foreach ($logs as $log)
                    <tr>
                        <td class="whitespace-nowrap">{{ $log->created_at }}</td>
                        <td>{{ $log->actor_name ?? 'Akun dihapus/tidak tersedia' }}</td>
                        <td>{{ $log->action }}</td>
                        <td>{{ $log->entity_type ? $log->entity_type.' #'.$log->entity_id : '—' }}</td>
                    </tr>
                @endforeach
            </x-table>
            <div class="mt-6">{{ $logs->links() }}</div>
        @endif
    </div>
@endsection
