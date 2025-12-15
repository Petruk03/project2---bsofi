<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function dashboard()
    {
        $totalProducts = Product::count();
        return view('dashboard', compact('totalProducts'));
    }

    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'category' => 'required|string|max:255',
        'price' => 'required|numeric',
        'description' => 'required|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $product = new Product();
    $product->name = $request->name;
    $product->category = $request->category;
    $product->price = $request->price;
    $product->description = $request->description;

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('assets/img/products'), $imageName); // Pindah ke public/assets/img/products/
        $product->image = 'public/assets/img/products/' . $imageName; // Simpan path lengkap
    }

    $product->save();

    return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
}

public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'category' => 'required|string|max:255',
        'price' => 'required|numeric',
        'description' => 'required|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $product = Product::findOrFail($id);
    $product->name = $request->name;
    $product->category = $request->category;
    $product->price = $request->price;
    $product->description = $request->description;

    if ($request->hasFile('image')) {
        // Hapus gambar lama jika ada
        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }
        $image = $request->file('image');
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('assets/img/products'), $imageName);
        $product->image = 'public/assets/img/products/' . $imageName; // Simpan path lengkap
    }

    $product->save();

    return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
}

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        if ($product->image) {
            Storage::disk('public')->delete('products/' . $product->image);
        }
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }
}