<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        Buku::create([
            'kategori_id' => 1,
            'kode_buku' => 'BK00001',
            'judul' => 'Belajar Pemrograman Laravel',
            'tahun_terbit' => 2024,
            'stok' => 15,
            'rak' => 'Rak A1',
        ]);

        Buku::factory(20)->create();
    }
}
