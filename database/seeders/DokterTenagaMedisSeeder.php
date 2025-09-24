<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DokterTenagaMedis;

class DokterTenagaMedisSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kategori' => 'Dokter',
                'nama' => 'dr. Andi Setiawan, Sp.PD',
                'spesialisasi' => 'Penyakit Dalam',
                'jabatan' => 'Dokter Spesialis Penyakit Dalam',
                'jadwal_praktik' => 'Senin - Jumat 09:00 - 12:00',
                'kontak' => '021-111222',
                'profil' => 'Berpengalaman lebih dari 10 tahun menangani pasien penyakit dalam.'
            ],
            [
                'kategori' => 'Perawat',
                'nama' => 'Suster Maria',
                'spesialisasi' => 'Perawat ICU',
                'jabatan' => 'Perawat Senior',
                'jadwal_praktik' => 'Shift Pagi & Malam',
                'kontak' => '021-333444',
                'profil' => 'Perawat ICU dengan dedikasi tinggi dalam merawat pasien kritis.'
            ],
        ];

        DokterTenagaMedis::insert($data);
    }
}
