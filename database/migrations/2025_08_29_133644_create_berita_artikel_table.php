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
        Schema::create('tbl_berita_artikel', function (Blueprint $table) {
    $table->id();
    $table->string('judul');               // Judul berita/artikel
    $table->text('isi')->nullable();       // Konten utama (boleh nullable)
    $table->string('kategori');            // Kategori (lebih fleksibel)
    $table->string('gambar')->nullable();  // URL gambar thumbnail
    $table->date('tanggal')->nullable();   // Tanggal publikasi
  $table->text('deskripsi')->nullable();
          // Ringkasan artikel
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_berita_artikel');
    }
};
