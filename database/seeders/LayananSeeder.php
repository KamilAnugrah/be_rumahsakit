<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Layanan;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_layanan' => 'IGD',
                'deskripsi' => 'Instalasi Gawat Darurat 24 jam',
                'jam_operasional' => '24 Jam',
                'kontak' => '021-123456'
            ],
            [
                'nama_layanan' => 'Rawat Jalan',
                'deskripsi' => 'Layanan konsultasi dengan dokter spesialis',
                'jam_operasional' => '08:00 - 16:00',
                'kontak' => '021-234567'
            ],
            [
                'nama_layanan' => 'Rawat Inap',
                'deskripsi' => 'Fasilitas rawat inap nyaman dengan berbagai kelas',
                'jam_operasional' => '24 Jam',
                'kontak' => '021-345678'
            ],
            [
                'nama_layanan' => 'Laboratorium',
                'deskripsi' => 'Pemeriksaan laboratorium lengkap',
                'jam_operasional' => '08:00 - 20:00',
                'kontak' => '021-456789'
            ],
            [
                'nama_layanan' => 'Radiologi',
                'deskripsi' => 'Pemeriksaan X-Ray, CT Scan, dan USG',
                'jam_operasional' => '08:00 - 18:00',
                'kontak' => '021-567890'
            ],
            [
                'nama_layanan' => 'Apotek',
                'deskripsi' => 'Menyediakan obat-obatan lengkap',
                'jam_operasional' => '08:00 - 21:00',
                'kontak' => '021-678901'
            ],
            [
                'nama_layanan' => 'Klinik Spesialis',
                'deskripsi' => 'Klinik dengan berbagai spesialisasi medis',
                'jam_operasional' => '08:00 - 17:00',
                'kontak' => '021-789012'
            ],
        ];

        Layanan::insert($data);
    }
}
