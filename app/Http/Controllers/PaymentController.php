<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function checkout()
    {
        return view('checkout');
    }

    public function processPayment(Request $request)
    {
        // simulasi pembayaran sukses
        return redirect('/')->with('success', 'Pembayaran berhasil!');
    }
}
