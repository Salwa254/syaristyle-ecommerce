@extends('layouts.main')

@section('content')
<div class="max-w-md mx-auto mt-10 bg-white p-6 rounded-xl shadow-md">
  <h2 class="text-2xl font-bold mb-4 text-center">Masuk ke SyariStyle</h2>

  <form action="#" method="POST">
    @csrf
    <label class="block font-semibold mb-2">Email</label>
    <input type="email" name="email" class="border rounded w-full p-2 mb-3" required>

    <label class="block font-semibold mb-2">Password</label>
    <input type="password" name="password" class="border rounded w-full p-2 mb-4" required>

    <button class="w-full bg-green-600 text-white py-2 rounded-md hover:bg-green-700 transition">
      Login
    </button>

    <p class="text-center text-sm text-gray-600 mt-3">
      Belum punya akun?
      <a href="#" class="text-green-700 font-semibold hover:underline">Daftar di sini</a>
    </p>
  </form>
</div>
@endsection
