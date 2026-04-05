<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kosongkan tabel dulu agar tidak duplicate
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('kategoris')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Data yang Rapi dan Final
        $kategori = [
            ['ket_kategori' => 'Sarana Kelas (Meja/Kursi/Papan)', 'created_at' => now(), 'updated_at' => now()],
            ['ket_kategori' => 'Kelistrikan & Pencahayaan', 'created_at' => now(), 'updated_at' => now()],
            ['ket_kategori' => 'Kamar Mandi & Sanitasi', 'created_at' => now(), 'updated_at' => now()],
            ['ket_kategori' => 'Laboratorium & Komputer', 'created_at' => now(), 'updated_at' => now()],
            ['ket_kategori' => 'Fasilitas Olahraga', 'created_at' => now(), 'updated_at' => now()],
            ['ket_kategori' => 'Kebersihan Lingkungan', 'created_at' => now(), 'updated_at' => now()],
            ['ket_kategori' => 'Fasilitas Umum (Kantin/Musholla/UKS)', 'created_at' => now(), 'updated_at' => now()],
            ['ket_kategori' => 'Lainnya', 'created_at' => now(), 'updated_at' => now()],
        ];

        // 3. Masukkan data
        DB::table('kategoris')->insert($kategori);
    }
}