<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\CategoryProduct;

class ProductController extends Controller
{
    public function index()
    {
        $data_toko = [
            'nama_toko' => 'Mimi Store',
            'alamat_toko' => 'Sukapura, depan pipin donat',
            'status_toko' => 'Aktif',
        ];

        $products = Product::with('category')
            ->orderBy('id_product', 'desc')
            ->paginate(10);

        return view('pages.products.index', compact('products', 'data_toko'));
    }

    // Menampilkan form untuk menambahkan product baru
    public function addProduct()
    {
        $categories = CategoryProduct::orderBy('category_name')->get();

        return view('pages.products.add', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_product' => ['required', 'min:4', 'max:20'],
            'stock_product' => ['required', 'integer', 'min:0'],
            'price_product' => ['required', 'integer', 'min:0'],
            'desc_product' => ['required', 'string'],
            'id_category' => ['required', 'integer', 'exists:category_products,id'],
        ], [
            'name_product.required' => 'Nama produk wajib diisi.',
            'name_product.min' => 'Nama produk minimal 4 karakter.',
            'name_product.max' => 'Nama produk maksimal 20 karakter.',
            'stock_product.required' => 'Stok produk wajib diisi.',
            'stock_product.integer' => 'Stok produk harus berupa angka bulat.',
            'stock_product.min' => 'Stok produk tidak boleh kurang dari 0.',
            'price_product.required' => 'Harga produk wajib diisi.',
            'price_product.integer' => 'Harga produk harus berupa angka bulat.',
            'price_product.min' => 'Harga produk tidak boleh kurang dari 0.',
            'desc_product.required' => 'Deskripsi produk wajib diisi.',
            'id_category.required' => 'Kategori produk wajib dipilih.',
            'id_category.integer' => 'Kategori produk tidak valid.',
            'id_category.exists' => 'Kategori produk tidak ditemukan.',
        ]);

        Product::create($validated);

        return redirect()
            ->route('product.index')
            ->with('message', 'Data Berhasil Ditambahkan');
    }

    public function show($id)
    {
        $detail_produk = Product::with('category')->findOrFail($id);

        return view('pages.products.show', compact('detail_produk'));
    }

    public function edit($id)
    {
        $updated_produk = Product::findOrFail($id);
        $categories = CategoryProduct::orderBy('category_name')->get();

        return view('pages.products.edit', compact('updated_produk', 'categories'));
    }

    public function update($id, Request $request)
    {
        $validated = $request->validate([
            'name_product' => ['required', 'min:4', 'max:20'],
            'stock_product' => ['required', 'integer', 'min:0'],
            'price_product' => ['required', 'integer', 'min:0'],
            'desc_product' => ['required', 'string'],
            'id_category' => ['required', 'integer', 'exists:category_products,id'],
        ], [
            'name_product.required' => 'Nama produk wajib diisi.',
            'name_product.min' => 'Nama produk minimal 4 karakter.',
            'name_product.max' => 'Nama produk maksimal 20 karakter.',
            'stock_product.required' => 'Stok produk wajib diisi.',
            'stock_product.integer' => 'Stok produk harus berupa angka bulat.',
            'stock_product.min' => 'Stok produk tidak boleh kurang dari 0.',
            'price_product.required' => 'Harga produk wajib diisi.',
            'price_product.integer' => 'Harga produk harus berupa angka bulat.',
            'price_product.min' => 'Harga produk tidak boleh kurang dari 0.',
            'desc_product.required' => 'Deskripsi produk wajib diisi.',
            'id_category.required' => 'Kategori produk wajib dipilih.',
            'id_category.integer' => 'Kategori produk tidak valid.',
            'id_category.exists' => 'Kategori produk tidak ditemukan.',
        ]);

        Product::findOrFail($id)->update($validated);

        return redirect()
            ->route('product.index')
            ->with('message', 'Data Berhasil Diupdate');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();

        return redirect()
            ->route('product.index')
            ->with('message', 'Data Berhasil Dihapus');
    }
}