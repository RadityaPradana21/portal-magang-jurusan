{{-- Pesan sesi dan ringkasan galat validasi. $errors hanya ada pada rute ber-middleware web, maka dicek dengan isset. --}}
@if (session('success') || session('status'))
    <x-alert type="success" class="mb-4">{{ session('success') ?? session('status') }}</x-alert>
@endif
@if (session('error'))
    <x-alert type="error" class="mb-4">{{ session('error') }}</x-alert>
@endif
@if (isset($errors) && $errors->any())
    <x-alert type="error" class="mb-4">Periksa kembali isian Anda: ada {{ $errors->count() }} kolom yang perlu diperbaiki.</x-alert>
@endif
