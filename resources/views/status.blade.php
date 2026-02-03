@extends('layouts.main')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-6 mt-6 text-center">
    <h2 class="text-2xl font-bold text-green-700 mb-4">Status Pesanan Anda</h2>

    <p class="text-gray-700 mb-2">Terima kasih telah berbelanja di <strong>SyariStyle</strong>!</p>
    <p class="text-gray-700 mb-4">Pesanan Anda sedang <span class="font-semibold text-yellow-600">dikemas</span>.</p>

    <div class="border-t border-gray-200 my-4"></div>

    <h3 class="text-lg font-bold text-green-800 mb-2">Informasi Pengiriman</h3>
    <p>Nama: <strong>{{ request('nama') }}</strong></p>
    <p>Alamat: <strong>{{ request('alamat') }}</strong></p>
    <p>Nomor HP: <strong>{{ request('no_hp') ?? '-' }}</strong></p>
    <p>Pembayaran: <strong>{{ strtoupper(request('pembayaran')) }}</strong></p>

    <div class="mt-6">
        <a href="/resi" class="bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800">
            Cetak Resi
        </a>
    </div>
</div>
@endsection
