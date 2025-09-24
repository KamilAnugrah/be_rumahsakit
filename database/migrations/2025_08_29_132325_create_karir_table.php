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
        Schema::create('tbl_karir', function (Blueprint $table) {
            $table->id();
            $table->string('judul'); // Nama posisi atau program (contoh: Perawat, IT Support, Program Magang Farmasi)
            $table->enum('tipe', ['lowongan', 'magang']); // Kategori: Lowongan Pekerjaan / Program Magang
            $table->text('deskripsi')->nullable(); // Deskripsi pekerjaan / magang
            $table->string('lokasi')->nullable(); // Lokasi penempatan
            $table->date('tanggal_mulai')->nullable(); // Tanggal mulai pendaftaran
            $table->date('tanggal_selesai')->nullable(); // Tanggal akhir pendaftaran
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_karir');
    }
};
