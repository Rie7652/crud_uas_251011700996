<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Koleksi extends Model
{
    protected $fillable = [
        'gambar',
        'nama_koleksi',
        'tahun',
        'kategori',
        'kategori_id',
        'lokasi_penyimpanan',
        'asal_koleksi',
        'keterangan',
    ];

    public function kategoriData(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}