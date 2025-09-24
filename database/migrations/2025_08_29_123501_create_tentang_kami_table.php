<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tbl_tentang_kami', function (Blueprint $table) {
            $table->id();
            $table->text('sejarah')->nullable(); // cerita sejarah rumah sakit
            $table->text('visi')->nullable(); // visi rumah sakit
            $table->text('misi')->nullable(); // misi rumah sakit
            $table->text('nilai')->nullable(); // nilai & budaya kerja
            $table->text('struktur_organisasi')->nullable(); // bisa simpan deskripsi atau link ke gambar struktur
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_tentang_kami');
    }
};
