<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_layanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_layanan');                 // IGD, Rawat Jalan, dll
            $table->text('deskripsi')->nullable();          // Deskripsi layanan
            $table->string('jam_operasional')->nullable();  // Contoh: "24 Jam", "08:00 - 16:00"
            $table->string('kontak')->nullable();           // Nomor telepon layanan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_layanan');
    }
};
