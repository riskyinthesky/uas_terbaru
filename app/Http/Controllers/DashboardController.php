<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // =============================
    // LIST PRODUK
    // =============================
    public function products()
    {
        $products = Product::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    // =============================
    // FORM TAMBAH
    // =============================
    public function create()
    {
        return view('admin.products.create');
    }

    // =============================
    // SIMPAN DATA
    // =============================
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string',
            'description' => 'nullable|string',
            'image'       => 'nullable|string',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
        ]);

        Product::create([
            'name'        => $request->name,
            'description' => $request->description,
            'image'       => $request->image,
            'price'       => $request->price,
            'stock'       => $request->stock,
        ]);

        return redirect()->route('admin.products')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    // =============================
    // FORM EDIT
    // =============================
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }

    // =============================
    // UPDATE DATA
    // =============================
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string',
            'description' => 'nullable|string',
            'image'       => 'nullable|string',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
        ]);

        $product = Product::findOrFail($id);

        $product->update([
            'name'        => $request->name,
            'description' => $request->description,
            'image'       => $request->image,
            'price'       => $request->price,
            'stock'       => $request->stock,
        ]);

        return redirect()->route('admin.products')
            ->with('success', 'Produk berhasil diperbarui');
    }

    // =============================
    // HAPUS DATA
    // =============================
    public function destroy($id)
    {
        Product::findOrFail($id)->delete();

        return redirect()->route('admin.products')
            ->with('success', 'Produk berhasil dihapus');
    }
}
