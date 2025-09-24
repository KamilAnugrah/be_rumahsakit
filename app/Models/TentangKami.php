<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TentangKami extends Model
{
    use HasFactory;

    protected $table = 'tbl_tentang_kami';

    protected $fillable = [
        'sejarah',
        'visi',
        'misi',
        'nilai',
        'struktur_organisasi',
    ];
}
