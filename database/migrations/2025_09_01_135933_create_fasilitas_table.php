<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_fasilitas', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // contoh: ICU / NICU, Ruang Operasi
            $table->text('deskripsi')->nullable(); // penjelasan singkat
            $table->string('lokasi')->nullable(); // lokasi dalam RS
            $table->integer('kapasitas')->nullable(); // kapasitas ruangan
            $table->string('kontak')->nullable(); // nomor kontak / penanggung jawab
            $table->timestamps();
        });
    }



    public function down(): void
    {
        Schema::dropIfExists('tbl_fasilitas');
    }
};
