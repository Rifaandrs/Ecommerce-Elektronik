<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class produkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tabel_produk')->insert([
            [
                'nama_produk' => 'Acer Swift Go 14 OLED',
                'deskripsi_produk' => 'Laptop ultra-portabel yang memadukan 
                desain aluminium elegan dengan performa bertenaga dari prosesor 
                Intel Core terbaru.',
                'harga_produk' => 12700000,
                'stok_produk' => 5,
                'kategori_id' => 1,
                'created_at' => now(),
            ],[
                'nama_produk' => 'Acer Nitro V 15 (ANV15-51)',
                'deskripsi_produk' => 'Laptop gaming tangguh yang dirancang 
                untuk performa maksimal dengan prosesor Intel Core Generasi ke-13 
                dan kartu grafis NVIDIA GeForce RTX.',
                'harga_produk' => 10999000,
                'stok_produk' => 8,
                'kategori_id' => 1,
                'created_at' => now(),
            ]
        ]);
    }
}
