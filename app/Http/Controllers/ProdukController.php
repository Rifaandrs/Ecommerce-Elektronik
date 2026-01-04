<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\produk;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    public function index(){
        $dataToko = [
            'nama_toko' => 'Rifaands Shop',
            'alamat'=> 'Purwakarta, Jawa Barat',
            'tipe_toko'=> 'Online Shop'
        ];
        $dataProduk = produk::get(); //query untuk mengambil semua data dari tabel produk
        // $queryBuilder = DB ::table('tabel_produk')->get(); //query untuk mengambil semua data dari tabel produk menggunakan query builder
        // dd($data);
        return view('pages.produk.show', [
            'dataToko' => $dataToko,
            'dataProduk' => $dataProduk,
        ]);
    }
        public function create(){
        return view('pages.produk.add');
    } 

public function store(Request $request){

        // validasi
        $request->validate([
            'nama_produk'=>'required',
            'deskripsi'=>'required',
            'harga'=>'required',
            'stok'=>'required',
        ]);

        // untuk menambahkaan dataa ke tb_produk
        // DB::table('tb_produk')->create([]);
        // query tambah data
        produk::create([
            'nama_produk'      => $request->nama_produk,
            'deskripsi_produk' => $request->deskripsi_produk,
            'harga_produk'     => $request->harga_produk, 
            'kategori_id'      => $request->kategori_id,
            'stok'             => $request->stok,
        ]);

        // setelah data berhasil di tambah, akan mengarahkan ke halaman /produk dan memberikan notif berhasil menambahkan data
        return redirect('/produk')->with('pesan','berhasil menambahkan data');

    }

}
