<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laptop;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Laptop::query();

        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('spesifikasi', 'like', '%' . $request->search . '%');
        }

        $laptops = $query->latest()->get();

        return view('catalog', compact('laptops'));
    }
}