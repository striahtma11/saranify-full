<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InputAspirasi extends Model
{
    // Pastikan nama tabel di sini sama dengan yang ada di file migration utama
    protected $table = 'input_aspirasis'; 
    protected $primaryKey = 'id_pelaporan'; // PK Custom sesuai ERD
    
    // Mengizinkan semua kolom diisi (termasuk status dan feedback baru)
    protected $guarded = [];

    // Relasi ke Siswa berdasarkan NISN
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nisn', 'nisn');
    }

    // Relasi ke Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }
    
    // Relasi ke Tanggapan (Aspirasi)
    public function aspirasi()
    {
        return $this->hasOne(Aspirasi::class, 'id_pelaporan', 'id_pelaporan');
    }
}