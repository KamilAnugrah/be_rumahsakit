<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_informasi_pasien_pengunjung', function (Blueprint $table) {
            $table->id();
            $table->string('kategori'); // Prosedur Pendaftaran, Hak & Kewajiban, Tata Tertib, Panduan Pengunjung
            $table->string('judul');    // Judul informasi
            $table->text('deskripsi');  // Penjelasan lengkap
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_informasi_pasien_pengunjung');
    }
};








