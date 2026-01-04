<?php

use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/beranda', function () {
    return view('pages.beranda',);
});

Route::get('/tentang',function(){
    return view('pages.tentang',[
        'nama'=>'Rifaa Andreasta',
        'umur'=>2,
        'alamat'=>'harapan yang tak kunjung datang ;)',
    ]);
});

Route::view('/kontak','pages.kontak');
Route::view('/beranda','pages.beranda');
Route::view('/produk','pages.produk');

// satu controller banyak method
Route ::get('/produk', [ProdukController::class,'index']); //read data menampilkan data
//
Route ::get('/produk/create', [ProdukController::class,'create']); //menampilkan form tambah data
Route ::post('/produk', [ProdukController::class,'store']); //proses tambah data


// Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
// Route::post('/login', [AuthController::class, 'processLogin']);
// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Route Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Route Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/beranda', [ProdukController::class, 'index'])->name('beranda');

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

// Route Keranjang
Route::get('/keranjang', function () {
    return view('pages.produk.keranjang');
})->name('keranjang');

// Route Checkout
Route::get('/checkout', function () {
    return view('pages.produk.checkout');
})->name('checkout');

Route::get('/admin', function () {
    return view('Admin.admin'); 
});

Route::get('/tabelProduk', function () {
    return view('Admin.tabelProduk'); 
});

Route::get('/tambahData', function () {
    return view('Admin.tambahData'); 
});