<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_dokter_tenaga_medis', function (Blueprint $table) {
            $table->id();
            $table->string('kategori')->nullable();         // Dokter / Perawat / Bidan
            $table->string('nama');
            $table->string('spesialisasi')->nullable();     // contoh: Penyakit Dalam, ICU
            $table->string('jabatan')->nullable();          // contoh: Dokter Spesialis, Perawat ICU
            $table->string('jadwal_praktik')->nullable();   // contoh: Senin - Jumat 09:00 - 12:00
            $table->string('kontak')->nullable();           // nomor telepon / email
            $table->text('profil')->nullable();             // deskripsi singkat profil
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_dokter_tenaga_medis');
    }
};
