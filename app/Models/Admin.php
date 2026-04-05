<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $table = 'admins';
    
    // Beritahu Laravel bahwa PK-nya adalah id_admin sesuai migration
    protected $primaryKey = 'id_admin'; 

    protected $fillable = [
        'username', 
        'password', 
        'telp', // Wajib ada di sini
        'nama_admin',
    ];

    protected $hidden = [
        'password',
    ];
}