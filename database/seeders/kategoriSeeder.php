<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class kategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tabel_kategori')->insert([
            [
                'nama_kategori' => 'Laptop',
                'deskripsi' => 'Koleksi perangkat komputer portabel 
                yang dirancang untuk mendukung produktivitas, kreativitas, 
                dan hiburan di mana saja dengan performa yang andal.',
            ],
        ]);
    }
}
