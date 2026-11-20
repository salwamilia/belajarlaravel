<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CategoryProduct;

class CategoryProductController extends Controller
{
    public function index()
    {
        $categories = CategoryProduct::withCount('products')
            ->orderBy('category_name')
            ->paginate(10);

        return view('pages.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('pages.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_name' => ['required', 'string'],
            'description' => ['required', 'string'],
        ], [
            'category_name.required' => 'Nama kategori wajib diisi.',
            'description.required' => 'Deskripsi kategori wajib diisi.',
        ]);

        CategoryProduct::create($validated);

        return redirect()
            ->route('category.index')
            ->with('message', 'Kategori berhasil ditambahkan.');
    }

    public function show(CategoryProduct $category)
    {
        $category->load('products');

        return view('pages.categories.show', compact('category'));
    }

    public function edit(CategoryProduct $category)
    {
        return view('pages.categories.edit', compact('category'));
    }

    public function update(Request $request, CategoryProduct $category)
    {
        $validated = $request->validate([
            'category_name' => ['required', 'string'],
            'description' => ['required', 'string'],
        ], [
            'category_name.required' => 'Nama kategori wajib diisi.',
            'description.required' => 'Deskripsi kategori wajib diisi.',
        ]);

        $category->update($validated);

        return redirect()
            ->route('category.index')
            ->with('message', 'Kategori berhasil diperbarui.');
    }

    public function destroy(CategoryProduct $category)
    {
        if ($category->products()->exists()) {
            return redirect()
                ->route('category.index')
                ->with('error', 'Kategori yang masih memiliki produk tidak dapat dihapus.');
        }

        $category->delete();

        return redirect()
            ->route('category.index')
            ->with('message', 'Kategori berhasil dihapus.');
    }
}
