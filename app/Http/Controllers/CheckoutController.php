<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        // nanti bisa ditambah proses checkout/pembayaran
        return view('checkout');
    }
}
