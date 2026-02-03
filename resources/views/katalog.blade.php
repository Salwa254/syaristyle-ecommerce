@extends('layouts.main')

@section('content')
<div class="container mx-auto px-6 py-8">
    <h2 class="text-3xl font-bold text-green-700 text-center mb-6">Katalog Produk SyariStyle</h2>

    <!-- ✅ Tambahan form pencarian produk -->
    <form action="/katalog" method="GET" class="flex justify-center mb-6">
        <input 
            type="text" 
            name="q" 
            placeholder="Cari produk..." 
            value="{{ request('q') }}" 
            class="border border-green-400 rounded-l-md p-2 w-1/2 focus:outline-none focus:ring-2 focus:ring-green-500"
        >
        <button class="bg-green-700 text-white px-4 rounded-r-md hover:bg-green-800">
            Cari
        </button>
    </form>
    <!-- ✅ Akhir tambahan -->

    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($produk as $p)
        <div class="bg-white border rounded-xl shadow hover:shadow-lg transition duration-200">
            <img src="{{ asset('images/'.$p->gambar) }}" alt="{{ $p->nama }}" class="w-full h-64 object-cover rounded-t-xl">
            <div class="p-4">
                <h3 class="text-lg font-semibold mb-2">{{ $p->nama }}</h3>
                <p class="text-gray-600 mb-3">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
                <a href="/produk/{{ $p->id }}" class="bg-green-700 text-white px-3 py-2 rounded-md hover:bg-green-800">
                    Lihat Detail
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
