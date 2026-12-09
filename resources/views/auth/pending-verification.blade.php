@extends('layouts.app')

@section('title', 'Menunggu verifikasi')
@section('heading', 'Menunggu verifikasi')

@section('content')
    <x-card class="max-w-2xl">
        <x-alert type="warning">Akun Mitra/HR Anda sedang menunggu persetujuan Admin.</x-alert>
    </x-card>
@endsection
