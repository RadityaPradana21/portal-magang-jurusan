@extends('layouts.app')

@section('title', 'Review Akses Bulanan')
@section('heading', 'Review Akses Bulanan')

@section('content')
    <x-card>
        <form method="GET" action="{{ route('admin.access-review.index') }}" class="flex flex-wrap items-end gap-4">
            <x-input name="month" label="Bulan review" type="month" :value="$month" required />
            <x-button type="submit">Tampilkan</x-button>
        </form>
        <p class="mt-4 text-sm text-ink-soft">Data mencakup akun Admin dan HR/Mitra, aktivitas masuk pada bulan terpilih, serta status akun saat ini.</p>
    </x-card>

    <div class="mt-6">
        @if ($accounts->isEmpty())
            <x-card><p class="text-ink-soft">Tidak ada akun Admin atau HR/Mitra untuk ditinjau.</p></x-card>
        @else
            <x-table :heads="['Nama', 'Role', 'Status akun', 'Masuk bulan ini', 'Terakhir masuk', 'Review']">
                @foreach ($accounts as $account)
                    <tr>
                        <td>{{ $account->name }}</td>
                        <td>{{ $account->role === 'admin' ? 'Admin' : 'HR/Mitra' }}</td>
                        <td><x-badge :tone="$account->status === 'active' ? 'success' : 'warning'">{{ $account->status === 'active' ? 'Aktif' : ucfirst($account->status) }}</x-badge></td>
                        <td>{{ $account->monthly_login_count }}</td>
                        <td>{{ $account->last_login_at ?? 'Belum pernah masuk' }}</td>
                        <td>
                            @if ($account->access_reviewed)
                                <x-badge tone="success">Ditinjau</x-badge>
                            @else
                                <form method="POST" action="{{ route('admin.access-review.mark', $account) }}">
                                    @csrf
                                    <input type="hidden" name="month" value="{{ $month }}">
                                    <x-button type="submit">Tandai ditinjau</x-button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-table>
            <div class="mt-6">{{ $accounts->links() }}</div>
        @endif
    </div>
@endsection
