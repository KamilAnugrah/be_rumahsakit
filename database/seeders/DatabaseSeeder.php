<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            TentangKamiSeeder::class,
            KontakKamiSeeder::class,
            InformasiPasienPengunjungSeeder::class,
            TentangKamiSeeder::class,
            KarirSeeder::class,
            BerandaSeeder::class,
            BeritaArtikelSeeder::class,
            LayananSeeder::class,
            DokterTenagaMedisSeeder::class,
            FasilitasSeeder::class,
            InformasiPasienPengunjungSeeder::class,



        ]);
    }
}
