<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Models\Siswa;
use App\Models\Kategori;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. SEED DATA ADMIN
        Admin::updateOrCreate(
            ['username' => 'admin_satria'],
            [
                'password' => Hash::make('password123'),
                'nama_admin' => 'Satria Hutama (Administrator)'
            ]
        );

        // 2. SEED DATA KATEGORI
        $kategori = [
            ['ket_kategori' => 'Kelistrikan'],
            ['ket_kategori' => 'Sarana Kelas'],
            ['ket_kategori' => 'Fasilitas Olahraga'],
            ['ket_kategori' => 'Laboratorium'],
            ['ket_kategori' => 'Kebersihan/Toilet'],
        ];

        foreach ($kategori as $k) {
            Kategori::updateOrCreate(['ket_kategori' => $k['ket_kategori']], $k);
        }

        // 3. SEED DATA SISWA (Pastikan semua kolom wajib diisi)
        Siswa::updateOrCreate(
            ['nisn' => '00112233'],
            [
                'nama_lengkap' => 'Siswa Tester',
                'kelas' => 'XII RPL 1',
                'telp' => '081234567890',
                'alamat' => 'Jl. Pendidikan No. 4, Tangerang', // TAMBAHKAN INI
                'password' => Hash::make('password')
            ]
        );
    }
}