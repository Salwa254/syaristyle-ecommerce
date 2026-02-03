@extends('layouts.main')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-6">
    <img src="{{ asset('images/'.$produk->gambar) }}" class="w-full h-96 object-cover rounded-md mb-4">
    <h2 class="text-2xl font-bold text-green-700 mb-3">{{ $produk->nama }}</h2>
    <p class="text-gray-700 mb-3">{{ $produk->deskripsi }}</p>
    <p class="text-xl font-semibold text-green-800 mb-4">
        Rp {{ number_format($produk->harga, 0, ',', '.') }}
    </p>
    <a href="/keranjang" class="bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800">
        Tambah ke Keranjang
    </a>

    <!-- ✅ Tambahan tombol kedua tanpa ubah isi yang sudah ada -->
    <div class="mt-4">
        <a href="/keranjang" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Lihat Keranjang
        </a>
    </div>
    <!-- ✅ Akhir tambahan -->
</div>
@endsection
