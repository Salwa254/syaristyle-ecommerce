@extends('layouts.main')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-6 mt-6">
    <h2 class="text-2xl font-bold text-green-700 mb-4">Checkout Pembelian</h2>

    <!-- ✅ Form checkout langsung diarahkan ke /status -->
    <form action="/status" method="POST">
        @csrf
        <label class="block mb-2 font-semibold">Nama Lengkap</label>
        <input type="text" name="nama" class="border rounded w-full p-2 mb-3" required>

        <label class="block mb-2 font-semibold">Alamat Pengiriman</label>
        <textarea name="alamat" class="border rounded w-full p-2 mb-3" rows="3" required></textarea>

        <label class="block mb-2 font-semibold">Nomor HP</label>
        <input type="text" name="no_hp" class="border rounded w-full p-2 mb-3" required>

        <label class="block mb-2 font-semibold">Metode Pembayaran</label>
        <select name="pembayaran" class="border rounded w-full p-2 mb-3" required>
            <option value="">-- Pilih Metode Pembayaran --</option>
            <option value="dana">DANA</option>
            <option value="ovo">OVO</option>
            <option value="gopay">GoPay</option>
            <option value="bank">Transfer Bank</option>
            <option value="cod">COD (Bayar di Tempat)</option>
        </select>

        <button type="submit" class="bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800">
            Konfirmasi Pembayaran
        </button>
    </form>
    <!-- ✅ Akhir form checkout -->
</div>
@endsection
