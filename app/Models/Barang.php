<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = [
        'kategori_id', 'kode_barang', 'nama_barang', 'satuan',
        'stok_minimum', 'lokasi_penyimpanan', 'keterangan',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function stokHarians(): HasMany
    {
        return $this->hasMany(StokHarian::class);
    }

    public function stokTerakhir(?string $sebelumTanggal = null): ?StokHarian
    {
        return $this->stokHarians()
            ->when($sebelumTanggal, fn ($query) => $query->whereDate('tanggal', '<', $sebelumTanggal))
            ->latest('tanggal')
            ->first();
    }
}
