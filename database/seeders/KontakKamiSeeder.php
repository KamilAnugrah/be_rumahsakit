<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KontakKamiSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tbl_kontak_kami')->insert([
            'alamat' => 'Jl. Mutiara 1, Kp. Sukamandi RT 01 RW 05 No. 69',
            'lokasi' => 'https://goo.gl/maps/xxxxxxx',
            'telepon' => '(021) 1234567',
            'email' => 'info@rsanugrah.com',
            'formulir_kontak' => 'Silakan isi form untuk pertanyaan seputar layanan.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
