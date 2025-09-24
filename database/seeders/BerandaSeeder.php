<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Beranda;

class BerandaSeeder extends Seeder
{
    public function run(): void
    {
      Beranda::create([
    'gambaran_singkat' => 'Rumah Sakit dengan layanan lengkap dan tenaga medis profesional.',
    'informasi_penting' => 'Memberikan pengumuman penting secara berkala.',
]);

    }
}
