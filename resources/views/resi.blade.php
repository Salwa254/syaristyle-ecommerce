@extends('layouts.main')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-6 mt-6 text-center">
    <h2 class="text-2xl font-bold text-green-700 mb-4">Resi Pesanan</h2>

    <p class="text-gray-700 mb-4">Pesanan Anda sedang dikirim ke alamat tujuan.</p>

    <p class="font-semibold">Nomor Resi: SYR{{ rand(10000,99999) }}</p>
    <p class="text-gray-600 mt-2">Gunakan nomor ini untuk melacak paket Anda.</p>

    <div class="mt-6">
        <a href="/katalog" class="bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800">
            Kembali ke Katalog
        </a>
    </div>
</div>
@endsection
