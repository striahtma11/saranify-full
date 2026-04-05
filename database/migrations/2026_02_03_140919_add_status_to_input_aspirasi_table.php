<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('input_aspirasis', function (Blueprint $table) {
            // Menambahkan kolom status sesuai spesifikasi soal UKK
            $table->enum('status', ['Menunggu', 'Proses', 'Selesai'])->default('Menunggu')->after('ket');
            // Tambahkan juga kolom feedback sekalian untuk respon admin
            $table->text('feedback')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('input_aspirasi', function (Blueprint $table) {
            //
        });
    }
};
