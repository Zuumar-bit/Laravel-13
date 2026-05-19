<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Serve gambar produk (bypass symlink Windows)
Route::get('/product-image/{filename}', function ($filename) {
    $path = Storage::disk('public')->path('products/' . $filename);
    if (!Storage::disk('public')->exists('products/' . $filename)) {
        abort(404);
    }
    return response()->file($path);
});

// Download struk transaksi
Route::get('/receipt/{id}', function ($id) {
    $filePath = storage_path('app/receipts/receipt_' . $id . '.txt');
    if (!File::exists($filePath)) {
        abort(404, 'Struk tidak ditemukan. Pastikan queue worker sudah berjalan.');
    }
    return response()->download($filePath, 'struk_' . $id . '.txt');
});
