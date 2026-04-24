<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            'Akademik',
            'Fasilitas',
            'Kebersihan',
            'Keamanan',
            'Lainnya',
        ];

        foreach ($kategoris as $kategori) {
            Kategori::query()->firstOrCreate(['ket_kategori' => $kategori]);
        }
    }
}
