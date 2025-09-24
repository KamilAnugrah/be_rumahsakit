<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KarirSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tbl_karir')->insert([
            [
                'judul' => 'Perawat IGD',
                'tipe' => 'lowongan',
                'deskripsi' => 'Melayani pasien di Instalasi Gawat Darurat.',
                'lokasi' => 'Rumah Sakit Anugrah - Jakarta',
                'tanggal_mulai' => now(),
                'tanggal_selesai' => now()->addDays(30),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Program Magang Farmasi',
                'tipe' => 'magang',
                'deskripsi' => 'Magang untuk mahasiswa jurusan Farmasi.',
                'lokasi' => 'Rumah Sakit Anugrah - Bandung',
                'tanggal_mulai' => now(),
                'tanggal_selesai' => now()->addDays(60),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
