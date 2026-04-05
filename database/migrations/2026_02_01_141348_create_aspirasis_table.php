<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aspirasis', function (Blueprint $table) {
            $table->id('id_aspirasi'); 
            
            // Relasi ke tabel input_aspirasis
            $table->foreignId('id_pelaporan')->constrained('input_aspirasis', 'id_pelaporan')->cascadeOnDelete();
            
            // Relasi ke tabel admins (Sekarang id_admin sudah ada di tabel admins)
            $table->foreignId('id_admin')->constrained('admins', 'id_admin');
            
            $table->dateTime('tgl_aspirasi')->useCurrent();
            $table->enum('status', ['0', 'proses', 'selesai'])->default('0');
            $table->text('feedback'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aspirasis');
    }
};