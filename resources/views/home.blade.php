@extends('layouts.main')

@section('content')
<h2 class="text-center text-2xl font-bold my-5">Koleksi Produk SyariStyle</h2>
<div class="grid grid-cols-3 gap-4 p-6">
  @foreach($produk as $p)
  <div class="border rounded-xl shadow-md p-3">
    <img src="{{ asset('images/'.$p->gambar) }}" alt="{{ $p->nama }}" class="w-full rounded-md mb-3">
    <h3 class="font-semibold">{{ $p->nama }}</h3>
    <p class="text-gray-600">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
    <a href="/produk/{{ $p->id }}" class="bg-green-600 text-white px-3 py-1 rounded-md mt-2 inline-block">Lihat Detail</a>
  </div>
  @endforeach
</div>
@endsection
