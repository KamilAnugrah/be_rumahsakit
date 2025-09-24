<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BeritaArtikel;

class BeritaArtikelSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kategori' => 'Kegiatan RS',
                'judul' => 'Donor Darah Rutin',
                'deskripsi' => 'Rumah sakit mengadakan kegiatan donor darah setiap bulan.',
                'isi' => 'Konten lengkap mengenai kegiatan donor darah yang rutin dilakukan di rumah sakit.',
                'gambar' => null,
                'tanggal' => now(),
            ],
            [
                'kategori' => 'Edukasi Kesehatan',
                'judul' => 'Pentingnya Cuci Tangan',
                'deskripsi' => 'Cuci tangan adalah langkah kecil untuk mencegah penyakit menular.',
                'isi' => 'Konten edukasi tentang pentingnya cuci tangan dengan sabun dan air mengalir.',
                'gambar' => null,
                'tanggal' => now(),
            ],
            [
                'kategori' => 'Artikel Medis',
                'judul' => 'Tips Hidup Sehat',
                'deskripsi' => 'Menjaga pola makan seimbang dan olahraga teratur dapat meningkatkan kualitas hidup.',
                'isi' => 'Artikel medis berisi tips hidup sehat sehari-hari.',
                'gambar' => null,
                'tanggal' => now(),
            ],
        ];

        BeritaArtikel::insert($data);
    }
}
