<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fasilitas;

class FasilitasSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Ruang Perawatan', 'deskripsi' => 'Ruang rawat inap dengan berbagai kelas'],
            ['nama' => 'ICU / NICU', 'deskripsi' => 'Unit perawatan intensif untuk dewasa dan bayi'],
            ['nama' => 'Ruang Operasi', 'deskripsi' => 'Ruang operasi dengan standar internasional'],
            ['nama' => 'Ambulans', 'deskripsi' => 'Layanan ambulans 24 jam'],
            ['nama' => 'Kantin', 'deskripsi' => 'Kantin dengan menu sehat untuk pasien & pengunjung'],
            ['nama' => 'Area Penunjang', 'deskripsi' => 'Area penunjang kenyamanan pasien dan keluarga'],
        ];
        Fasilitas::insert($data);



    }
}


