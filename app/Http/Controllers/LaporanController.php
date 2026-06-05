<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\StokHarian;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function stok(Request $request): View
    {
        $stokHarians = StokHarian::with('barang.kategori')
            ->when($request->tanggal_awal, fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
            ->when($request->tanggal_akhir, fn ($q, $v) => $q->whereDate('tanggal', '<=', $v))
            ->when(! $request->tanggal_awal && ! $request->tanggal_akhir, fn ($q) => $q->whereDate('tanggal', today()))
            ->when($request->kategori_id, fn ($q, $v) => $q->whereHas('barang', fn ($b) => $b->where('kategori_id', $v)))
            ->when($request->barang_id, fn ($q, $v) => $q->where('barang_id', $v))
            ->orderBy('tanggal')
            ->orderBy('barang_id')
            ->get();

        $stokRendah = $stokHarians->filter(fn (StokHarian $stok) => $stok->stok_sisa <= $stok->barang->stok_minimum);
        $pemakaianTerbanyak = StokHarian::with('barang.kategori')
            ->selectRaw('barang_id, SUM(barang_terpakai) as total_terpakai')
            ->when($request->tanggal_awal, fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
            ->when($request->tanggal_akhir, fn ($q, $v) => $q->whereDate('tanggal', '<=', $v))
            ->when($request->kategori_id, fn ($q, $v) => $q->whereHas('barang', fn ($b) => $b->where('kategori_id', $v)))
            ->when($request->barang_id, fn ($q, $v) => $q->where('barang_id', $v))
            ->groupBy('barang_id')
            ->orderByDesc('total_terpakai')
            ->limit(10)
            ->get();

        return view('laporan.stok', [
            'stokHarians' => $stokHarians,
            'stokRendah' => $stokRendah,
            'pemakaianTerbanyak' => $pemakaianTerbanyak,
            'kategoris' => Kategori::orderBy('nama_kategori')->get(),
            'barangs' => Barang::with('kategori')->orderBy('nama_barang')->get(),
        ]);
    }
}
