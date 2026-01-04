<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class produk extends Model
{
    // inisialisasi tabel produk
    protected $table = 'tabel_produk';

    // inisialisasi primary key di dalam tabel
    protected $primaryKey = 'id_produk';

    // inisialisasi data yang dapat diisi
    // protected $fillable = [
    //     'nama_produk',
    //     'deskripsi_produk',
    //     'harga_produk',
    //     'stok_produk',
    // ];

    // inisialisasi data yang tidak boleh diisi
    protected $guarded = ['id_produk'];
}
