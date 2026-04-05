<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Siswa;
use Illuminate\Support\Facades\Hash;

class ResetSiswaPasswordSeeder extends Seeder
{
    public function run()
    {
        $siswas = Siswa::all();
        foreach ($siswas as $siswa) {
            // Set password default jadi 'password' (ter-hash)
            $siswa->password = Hash::make('password'); 
            $siswa->save();
        }
    }
}