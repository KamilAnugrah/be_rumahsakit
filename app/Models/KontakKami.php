<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KontakKami extends Model
{
     protected $table = 'tbl_kontak_kami';

    protected $fillable = [
        'alamat',
        'lokasi',
        'telepon',
        'email',
        'formulir_kontak',
    ];
}
