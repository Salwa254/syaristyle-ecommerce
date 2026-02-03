<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();
        if ($request->has('q')) {
            $query->where('nama', 'like', '%'.$request->q.'%');
        }
        $produk = $query->get();
        return view('katalog', compact('produk'));
    }

    public function show($id)
    {
        $produk = Product::findOrFail($id);
        return view('detail', compact('produk'));
    }
}
