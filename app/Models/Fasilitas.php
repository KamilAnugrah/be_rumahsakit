<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    use HasFactory;

    protected $table = 'tbl_fasilitas';

    protected $fillable = [
        'nama',
        'deskripsi',
        'lokasi',
        'kapasitas',
        'kontak',
    ];

}
