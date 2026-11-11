<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\CategoryProduct;

class ProductController extends Controller
{
    // Menampilkan seluruh data product
    public function index()
    {
        $products = Product::with('category')->get();

        return view('products.index', compact('products'));
    }

    // Menampilkan form untuk menambahkan product baru
    public function addProduct()
    {
        $categories = CategoryProduct::orderBy('category_name')->get();

        return view('products.add', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_product' => ['required', 'string', 'max:150'],
            'stock_product' => ['required', 'integer', 'min:0'],
            'price_product' => ['required', 'integer', 'min:0'],
            'desc_product' => ['required', 'string'],
            'id_category' => ['required', 'integer', 'exists:category_products,id'],
        ]);

        Product::create($validated);

        return redirect()
            ->route('product.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }
}
