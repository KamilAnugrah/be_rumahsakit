<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beranda extends Model
{
    use HasFactory;

    protected $table = 'tbl_beranda';

    protected $fillable = [
        'gambaran_singkat',
        'informasi_penting',
    ];
}
