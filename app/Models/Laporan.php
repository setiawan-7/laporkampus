<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
        'catatan',
    ];
    public function user(): BelongsTo
{
    return $this->belongsTo(User::class, 'user_id');
}
}