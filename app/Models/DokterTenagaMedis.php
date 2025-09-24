<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DokterTenagaMedis extends Model
{
    use HasFactory;

    protected $table = 'tbl_dokter_tenaga_medis';

    protected $fillable = [
        'nama',
        'spesialisasi',
        'jabatan',
        'jadwal_praktik',
        'kontak',
        'profil',
        'kategori',
    ];
}
