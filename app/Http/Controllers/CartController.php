<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        // nanti bisa ditambah daftar item keranjang dari database
        return view('keranjang');
    }
}
