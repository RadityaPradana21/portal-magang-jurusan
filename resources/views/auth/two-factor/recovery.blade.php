@extends('layouts.app')

@section('title', 'Kode pemulihan')
@section('heading', 'Kode pemulihan')

@section('content')
    <x-alert type="warning">Simpan kode pemulihan ini. Kode ditampilkan hanya sekali.</x-alert>
    <x-card class="mt-6 max-w-2xl">
        <ul class="grid gap-2">
            @foreach ($codes as $code)
                <li class="font-mono text-sm text-ink">{{ $code }}</li>
            @endforeach
        </ul>
    </x-card>
@endsection
