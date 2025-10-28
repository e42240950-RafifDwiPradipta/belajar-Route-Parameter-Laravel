<?php

use Illuminate\Support\Facades\Route;

// Halaman utama (pilihan wisata)
Route::get('/', function () {
    $wisataList = [
        ['nama' => 'Pantai Papuma', 'harga' => 20000],
        ['nama' => 'Watu Ulo', 'harga' => 15000],
        ['nama' => 'Kawah Ijen', 'harga' => 30000],
        ['nama' => 'Air Terjun Tumpak Sewu', 'harga' => 100000],
    ];

    return view('home', compact('wisataList'));
});

// Halaman detail tiket
Route::get('/tiket/{tempat}/{harga}', function ($tempat, $harga) {
    return view('tiket', [
        'tempat' => $tempat,
        'harga' => number_format($harga, 0, ',', '.')
    ]);
});
Route::get('/profil/{budi}', function ($budi) { 
return "Halo, ini adalah profil milik: <b>$budi</b>"; 
}); 
Route::get('/produk/{kategori}/{id}', function ($kategori, $id) { 
return "Kategori: <b>$kategori</b> <br> ID Produk: <b>$id</b>"; 
});