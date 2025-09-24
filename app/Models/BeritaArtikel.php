<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BeritaArtikel extends Model
{
    use HasFactory;

    protected $table = 'tbl_berita_artikel';

    protected $fillable = [
        'judul',
        'isi',
        'kategori',
        'gambar',
        'tanggal',
        'deskripsi',
    ];
}
