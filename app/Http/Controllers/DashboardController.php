<?php

namespace App\Http\Controllers;

use App\Models\Laptop;

class DashboardController extends Controller
{
    public function index()
    {
        // total produk
        $totalProduk = Laptop::count();

        // laptop baru (5 terbaru)
        $produkBaru = Laptop::latest()->take(5)->get();

        // laptop stok habis
        $stokHabis = Laptop::where('stok', 0)->latest()->get();

        return view('dashboard', compact(
            'totalProduk',
            'produkBaru',
            'stokHabis'
        ));
    }
}