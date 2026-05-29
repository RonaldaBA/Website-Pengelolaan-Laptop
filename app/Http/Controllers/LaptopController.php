<?php

namespace App\Http\Controllers;

use App\Models\Laptop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaptopController extends Controller
{
    public function index(Request $request)
    {
        $query = Laptop::query();

        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('spesifikasi', 'like', '%' . $request->search . '%');
        }

        $laptops = $query->latest()->get();

        return view('dashboard.admincatalog', compact('laptops'));
    }

    public function create()
    {
        return view('dashboard.admincatalog-create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'spesifikasi' => ['required', 'string'],
            'stok' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', 'in:Baru,Bekas'],
            'harga' => ['required', 'numeric', 'min:0'],
            'gambar' => ['nullable', 'image', 'max:2048'],
        ]);

        // default placeholder
        $gambarPath = 'laptop-placeholder.jpg';

        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('laptops', 'public');
        }

        Laptop::create([
            'nama' => $validated['nama'],
            'spesifikasi' => $validated['spesifikasi'],
            'stok' => $validated['stok'],
            'kondisi' => $validated['kondisi'],
            'harga' => $validated['harga'],
            'gambar' => $gambarPath,
        ]);

        return redirect()
            ->route('dashboard.catalog')
            ->with('success', 'Data laptop berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $laptop = Laptop::findOrFail($id);

        return view('dashboard.admincatalog-edit', compact('laptop'));
    }

    public function update(Request $request, $id)
    {
        $laptop = Laptop::findOrFail($id);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'spesifikasi' => ['required', 'string'],
            'stok' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', 'in:Baru,Bekas'],
            'harga' => ['required', 'numeric', 'min:0'],
            'gambar' => ['nullable', 'image', 'max:2048'],
        ]);

        // jika ada gambar baru
        if ($request->hasFile('gambar')) {

            // hapus gambar lama jika bukan placeholder
            if ($laptop->gambar && $laptop->gambar !== 'laptop-placeholder.jpg') {
                Storage::disk('public')->delete($laptop->gambar);
            }

            $validated['gambar'] = $request->file('gambar')->store('laptops', 'public');
        }

        $laptop->update($validated);

        return redirect()
            ->route('dashboard.catalog')
            ->with('success', 'Data laptop berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $laptop = Laptop::findOrFail($id);

        if ($laptop->gambar && $laptop->gambar !== 'laptop-placeholder.jpg') {
            Storage::disk('public')->delete($laptop->gambar);
        }

        $laptop->delete();

        return redirect()
            ->route('dashboard.catalog')
            ->with('success', 'Data laptop berhasil dihapus.');
    }

    public function increaseStock(Laptop $laptop)
    {
        $laptop->increment('stok');

        return back()->with('success', 'Stok berhasil ditambahkan.');
    }

    public function decreaseStock(Laptop $laptop)
    {
        if ($laptop->stok <= 0) {
            return back()->with('error', 'Stok sudah 0, tidak bisa dikurangi.');
        }

        $laptop->decrement('stok');

        return back()->with('success', 'Stok berhasil dikurangi.');
    }
}
