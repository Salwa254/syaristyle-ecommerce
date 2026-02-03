@extends('layouts.main')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-6">
    <h2 class="text-2xl font-bold text-green-700 mb-4">Keranjang Belanja</h2>
    <p class="text-gray-600">Belum ada produk di keranjang Anda.</p>

    <!-- ✅ Tambahan tombol tanpa mengubah isi sebelumnya -->
    <div class="mt-6 text-center">
        <a href="/checkout" class="bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800">
            Lanjut ke Checkout
        </a>
    </div>
    <!-- ✅ Akhir tambahan -->
</div>
@endsection
