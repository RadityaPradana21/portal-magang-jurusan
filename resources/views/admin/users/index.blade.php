@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('heading', 'Manajemen Pengguna')

@section('content')
    <x-card>
        <form method="GET" action="{{ route('admin.users.index') }}" class="grid gap-4 sm:grid-cols-4">
            <x-input name="q" label="Cari nama atau email" :value="$filters['q'] ?? ''" />
            <x-select name="role" label="Role" :options="['' => 'Semua role', 'admin' => 'Admin', 'hr' => 'HR/Mitra', 'mahasiswa' => 'Mahasiswa']" :selected="$filters['role'] ?? ''" />
            <x-select name="status" label="Status akun" :options="['' => 'Semua status', 'active' => 'Aktif', 'suspended' => 'Ditangguhkan', 'pending' => 'Menunggu']" :selected="$filters['status'] ?? ''" />
            <div class="flex items-end"><x-button type="submit">Cari</x-button></div>
        </form>
    </x-card>

    <div class="mt-6">
        @if ($users->isEmpty())
            <x-card><p class="text-ink-soft">Tidak ada Pengguna yang sesuai.</p></x-card>
        @else
            <x-table :heads="['Nama', 'Role', 'Status', 'Tindakan']">
                @foreach ($users as $user)
                    <tr>
                        <td>
                            <p class="font-semibold">{{ $user->name }}</p>
                            <p class="text-xs text-ink-soft">{{ $user->email }}</p>
                        </td>
                        <td>{{ ['admin' => 'Admin', 'hr' => 'HR/Mitra', 'mahasiswa' => 'Mahasiswa'][$user->role] ?? $user->role }}</td>
                        <td><x-badge :tone="$user->status === 'active' ? 'success' : 'warning'">{{ $user->status === 'active' ? 'Aktif' : ucfirst($user->status) }}</x-badge></td>
                        <td>
                            @if ($user->is(auth()->user()))
                                <span class="text-sm text-ink-soft">Akun Anda tidak dapat ditangguhkan.</span>
                            @elseif ($user->status === 'active')
                                <form method="POST" action="{{ route('admin.users.suspend', $user) }}" data-confirm="Tangguhkan akun ini?">
                                    @csrf
                                    @method('PATCH')
                                    <x-button type="submit" variant="danger">Tangguhkan</x-button>
                                </form>
                            @elseif ($user->status === 'suspended')
                                <form method="POST" action="{{ route('admin.users.activate', $user) }}" data-confirm="Aktifkan kembali akun ini?">
                                    @csrf
                                    @method('PATCH')
                                    <x-button type="submit">Aktifkan</x-button>
                                </form>
                            @else
                                <span class="text-sm text-ink-soft">Tidak ada tindakan.</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-table>
            <div class="mt-6">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
