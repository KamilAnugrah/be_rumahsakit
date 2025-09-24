<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InformasiPasienPengunjung extends Model
{
    use HasFactory;

    protected $table = 'tbl_informasi_pasien_pengunjung';

    protected $fillable = [
        'kategori',
        'judul',
        'deskripsi',
    ];
}
