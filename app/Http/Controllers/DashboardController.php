<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\StokHarian;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $tanggal = today()->toDateString();
        $stokHariIni = StokHarian::with('barang.kategori')->whereDate('tanggal', $tanggal)->get();
        $stokHariIniByBarang = $stokHariIni->keyBy('barang_id');
        $stokTerakhirByBarang = StokHarian::whereDate('tanggal', '<', $tanggal)->latest('tanggal')->get()->unique('barang_id')->keyBy('barang_id');
        $barangs = Barang::with('kategori')->orderBy('nama_barang')->get();
        $stokRendah = $barangs->filter(function (Barang $barang) use ($stokHariIniByBarang, $stokTerakhirByBarang) {
            $stok = $stokHariIniByBarang->get($barang->id)?->stok_sisa
                ?? $stokTerakhirByBarang->get($barang->id)?->stok_sisa
                ?? 0;

            $barang->stok_terkini = (float) $stok;

            return $stok <= $barang->stok_minimum;
        });

        return view('dashboard', [
            'totalKategori' => Kategori::count(),
            'totalBarang' => Barang::count(),
            'stokMasukHariIni' => StokHarian::whereDate('tanggal', $tanggal)->sum('barang_masuk'),
            'stokTerpakaiHariIni' => StokHarian::whereDate('tanggal', $tanggal)->sum('barang_terpakai'),
            'jumlahStokRendah' => $stokRendah->count(),
            'stokRendah' => $stokRendah,
            'stokHariIni' => $stokHariIni,
        ]);
    }
}
