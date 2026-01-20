<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Route GET - Menampilkan halaman welcome
Route::get('/', function () {
    return view('welcome');
});

// Route GET dengan Parameter
Route::get('/hello/{name}', function ($name) {
    return "Hello, " . ucfirst($name) . "!";
});

// Route GET Query String
Route::get('/greet', function (Request $request) {
    $name = $request->query('name', 'Guest');
    return "Welcome, " . $name . "!";
});

// Route POST - Menerima data dari form
Route::post('/submit', function (Request $request) {
    $data = $request->all();
    return response()->json([
        'message' => 'Data diterima',
        'data' => $data
    ], 200);
});

// Route GET Form
Route::get('/form', function () {
    return view('form');
});

// Route POST dengan Validasi
Route::post('/validate', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'age' => 'required|integer|min:1'
    ]);

    return response()->json([
        'message' => 'Validasi berhasil',
        'validated_data' => $validated
    ], 200);
});

// Route untuk test manual
Route::get('/tes-manual', function () {
    return "Route manual muncul";
});

// ============ PRODUCT ROUTES ============
Route::get('/products', function () {
    // Data produk dummy
    $products = [
        ['id' => 1, 'nama' => 'Laptop Dell', 'deskripsi' => 'Laptop gaming berkualitas', 'harga' => 'Rp 12.000.000', 'stok' => 15],
        ['id' => 2, 'nama' => 'Mouse Logitech', 'deskripsi' => 'Mouse gaming dengan 8000 DPI', 'harga' => 'Rp 500.000', 'stok' => 50],
        ['id' => 3, 'nama' => 'Keyboard Mechanical', 'deskripsi' => 'Keyboard RGB mechanical switch', 'harga' => 'Rp 1.500.000', 'stok' => 25],
        ['id' => 4, 'nama' => 'Monitor LG 27"', 'deskripsi' => 'Monitor 4K dengan 144Hz', 'harga' => 'Rp 5.500.000', 'stok' => 10],
        ['id' => 5, 'nama' => 'Headset Razer', 'deskripsi' => 'Headset gaming wireless', 'harga' => 'Rp 2.000.000', 'stok' => 30],
    ];

    return view('products', ['products' => $products]);
});

// ============ CATEGORY ROUTES ============
Route::get('/categories', function () {
    // Data kategori dummy
    $categories = [
        ['id' => 1, 'nama' => 'Elektronik', 'aksi' => 'Edit / Hapus'],
        ['id' => 2, 'nama' => 'Peralatan Gaming', 'aksi' => 'Edit / Hapus'],
        ['id' => 3, 'nama' => 'Accessories', 'aksi' => 'Edit / Hapus'],
        ['id' => 4, 'nama' => 'Furniture', 'aksi' => 'Edit / Hapus'],
    ];

    return view('categories', ['categories' => $categories]);
});