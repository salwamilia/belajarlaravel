<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama' => 'Salwa Putri Amilia',
        'kelas' => 'D4SM-48-05',
        'nim' => '707082400114',
    ]);
});

Route::view('/contact', 'pages.contact');

Route::get('/latihan', function () {
    $matakuliah = [
        'Pemrograman Web',
        'Basis Data',
        'UI/UX'
    ];

    return view('pages.latihan', [
        'matakuliah' => $matakuliah
    ]);
});

Route::get('/product', [ProductController::class, 'index'])->name('product.index');
Route::get('/product/addProduct', [ProductController::class, 'addProduct'])->name('product.addProduct');
Route::post('/product', [ProductController::class, 'store'])->name('product.store');
