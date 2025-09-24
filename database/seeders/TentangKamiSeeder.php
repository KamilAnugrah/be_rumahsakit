<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TentangKamiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('tbl_tentang_kami')->insert([
            'sejarah' => 'Rumah Sakit Anugrah berdiri sejak ...',
            'visi' => 'Menjadi rumah sakit pilihan utama dengan pelayanan berkualitas.',
            'misi' => 'Memberikan pelayanan kesehatan yang profesional, ramah, dan terjangkau.',
            'nilai' => 'Integritas, Kepedulian, Profesionalisme, Inovasi.',
            'struktur_organisasi' => 'Struktur organisasi terdiri dari Direktur, Kepala Medis, Kepala Keperawatan, dll.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
