@extends('layouts.app')

@section('title', 'Daftar Pelamar')
@section('heading', 'Daftar Pelamar')

@section('content')
    <x-card :title="$job->title">
        @if ($applications->isEmpty())
            <p class="text-ink-soft">Belum ada Pelamar untuk Lowongan ini.</p>
        @else
            <x-table :heads="['Nama Pelamar', 'Status Lamaran', 'NIM', 'Telepon', 'Tindakan']">
                @foreach ($applications as $application)
                    <tr>
                        <td>{{ $application['student_name'] }}</td>
                        <td><x-badge>{{ $application['status'] }}</x-badge></td>
                        <td>{{ $application['nim'] }}</td>
                        <td>{{ $application['phone'] }}</td>
                        <td>
                            <x-button href="{{ route('hr.pelamar.show', $application['id']) }}" variant="secondary">Lihat Detail</x-button>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <div class="mt-6">
                {{ $applications->links() }}
            </div>
        @endif
    </x-card>
@endsection
