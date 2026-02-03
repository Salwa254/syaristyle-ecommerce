<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>SyariStyle - Keanggunan Modern</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body class="bg-gray-50">
  <header class="bg-green-700 text-white p-4">
    <div class="container mx-auto flex justify-between">
      <h1 class="text-2xl font-bold">SyariStyle</h1>
      <nav class="space-x-4">
        <a href="/" class="hover:underline">Beranda</a>
        <!-- ✅ Tambahan menu Katalog -->
        <a href="/katalog" class="hover:underline">Katalog</a>
        <a href="/keranjang" class="hover:underline">Keranjang</a>
        <!-- ✅ Tambahan baru -->
        <a href="/checkout" class="hover:underline">Checkout</a>
        <a href="/tentang" class="hover:underline">Tentang Kami</a>
        <!-- ✅ Akhir tambahan -->
        <a href="/login" class="hover:underline">Login</a>
      </nav>
    </div>
  </header>

  <main class="container mx-auto py-6">
    @yield('content')
  </main>

  <footer class="bg-gray-800 text-white text-center py-3 mt-5">
    © 2026 SyariStyle. Semua Hak Dilindungi.
  </footer>
</body>
</html>
