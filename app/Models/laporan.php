<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';

    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'bukti',
        'kategori',
        'prioritas',
        'unit_tujuan',
        'status',
        'lokasi',
    ];
}