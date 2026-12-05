<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CategoryProduct;
use Illuminate\Http\JsonResponse;

class CategoryProductApiController extends Controller
{
    public function index(): JsonResponse
    {
        // Disesuaikan menggunakan 'id' sesuai tabel category_products kamu
        $categories = CategoryProduct::orderBy('id', 'asc')->get();

        return response()->json([
            'success'    => true,
            'message'    => 'Daftar kategori produk berhasil diambil',
            'total_data' => $categories->count(),
            'data'       => $categories,
        ], 200);
    }

    public function show($id): JsonResponse
    {
        $category = CategoryProduct::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => "Data kategori dengan ID $id tidak ditemukan",
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail kategori produk berhasil diambil',
            'data'    => $category,
        ], 200);
    }
}