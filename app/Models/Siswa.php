<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Siswa extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'siswas';
    
    // Karena primary key bukan 'id', tapi 'nisn'
    protected $primaryKey = 'nisn';
    
    // Karena NISN bukan auto-increment
    public $incrementing = false; 
    
    // Tipe data primary key adalah string
    protected $keyType = 'string';

    protected $fillable = [
        'nisn', 
        'nama_lengkap', 
        'kelas', 
        'telp', 
        'alamat', 
        'password'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];
}