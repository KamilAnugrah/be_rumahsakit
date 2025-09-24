<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\InformasiPasienPengunjung;

class InformasiPasienPengunjungSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kategori' => 'Prosedur Pendaftaran',
                'judul' => 'Langkah-langkah Pendaftaran Pasien',
                'deskripsi' => 'Pasien baru wajib membawa KTP/Identitas resmi dan kartu BPJS (jika ada). Registrasi dilakukan di loket pendaftaran.'
            ],
            [
                'kategori' => 'Hak & Kewajiban Pasien',
                'judul' => 'Hak Pasien',
                'deskripsi' => 'Pasien berhak mendapatkan pelayanan medis sesuai standar, privasi, dan informasi yang jelas tentang kondisi kesehatan.'
            ],
            [
                'kategori' => 'Tata Tertib',
                'judul' => 'Peraturan Umum',
                'deskripsi' => 'Pengunjung wajib menjaga ketertiban, tidak merokok di area rumah sakit, dan mengikuti aturan jam besuk.'
            ],
            [
                'kategori' => 'Panduan Pengunjung',
                'judul' => 'Jam Besuk',
                'deskripsi' => 'Jam besuk pasien rawat inap: 10:00 - 12:00 dan 17:00 - 19:00. Maksimal 2 pengunjung dalam satu waktu.'
            ],
        ];

        InformasiPasienPengunjung::insert($data);
    }
}
