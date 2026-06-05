<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StokHarian extends Model
{
    protected $table = 'stok_harian';

    protected $fillable = [
        'barang_id',
        'tanggal',
        'stok_awal',
        'barang_masuk',
        'barang_terpakai',
        'stok_sisa',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'stok_awal' => 'decimal:2',
        'barang_masuk' => 'decimal:2',
        'barang_terpakai' => 'decimal:2',
        'stok_sisa' => 'decimal:2',
    ];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }
}
