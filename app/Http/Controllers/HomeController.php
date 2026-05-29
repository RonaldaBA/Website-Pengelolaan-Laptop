<?php

namespace App\Http\Controllers;

use App\Models\Laptop;

class HomeController extends Controller
{
    public function index()
    {
        $produk = Laptop::latest()->take(4)->get();

        $totalProduk = Laptop::count();

        return view('home', compact('produk', 'totalProduk'));
    }
}