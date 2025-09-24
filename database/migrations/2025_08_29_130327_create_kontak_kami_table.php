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
         Schema::create('tbl_kontak_kami', function (Blueprint $table) {
            $table->id();
            $table->string('alamat')->nullable(); // Alamat & Lokasi
            $table->string('lokasi')->nullable(); // Bisa simpan link Google Maps
            $table->string('telepon')->nullable(); // Nomor Telepon
            $table->string('email')->nullable(); // Email RS
            $table->text('formulir_kontak')->nullable(); // Bisa simpan pesan/form kontak online
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_kontak_kami');
    }
};
