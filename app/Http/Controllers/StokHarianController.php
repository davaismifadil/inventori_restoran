<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\StokHarian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StokHarianController extends Controller
{
    public function input(Request $request): View
    {
        $tanggal = $request->input('tanggal', today()->toDateString());
        $barangs = Barang::with('kategori')->orderBy('nama_barang')->get();
        $stokByBarang = StokHarian::whereDate('tanggal', $tanggal)->get()->keyBy('barang_id');
        $stokTerakhir = StokHarian::whereDate('tanggal', '<', $tanggal)
            ->orderByDesc('tanggal')
            ->get()
            ->unique('barang_id')
            ->keyBy('barang_id');

        return view('stok-harian.input', compact('tanggal', 'barangs', 'stokByBarang', 'stokTerakhir'));
    }

    public function simpan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'stok' => ['required', 'array'],
            'stok.*.barang_id' => ['required', 'exists:barang,id'],
            'stok.*.stok_awal' => ['required', 'numeric', 'min:0'],
            'stok.*.barang_masuk' => ['required', 'numeric', 'min:0'],
            'stok.*.barang_terpakai' => ['required', 'numeric', 'min:0'],
            'stok.*.catatan' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($data) {
            foreach ($data['stok'] as $item) {
                $tersedia = (float) $item['stok_awal'] + (float) $item['barang_masuk'];
                if ((float) $item['barang_terpakai'] > $tersedia) {
                    throw ValidationException::withMessages([
                        'stok' => 'Barang terpakai tidak boleh lebih besar dari stok awal + barang masuk.',
                    ]);
                }

                StokHarian::updateOrCreate(
                    ['barang_id' => $item['barang_id'], 'tanggal' => $data['tanggal']],
                    [
                        'stok_awal' => $item['stok_awal'],
                        'barang_masuk' => $item['barang_masuk'],
                        'barang_terpakai' => $item['barang_terpakai'],
                        'stok_sisa' => $tersedia - (float) $item['barang_terpakai'],
                        'catatan' => $item['catatan'] ?? null,
                    ]
                );
            }
        });

        return redirect()->route('stok-harian.input', ['tanggal' => $data['tanggal']])->with('success', 'Stok harian berhasil disimpan.');
    }

    public function riwayat(Request $request): View
    {
        $stokHarians = StokHarian::with('barang.kategori')
            ->when($request->tanggal_awal, fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
            ->when($request->tanggal_akhir, fn ($q, $v) => $q->whereDate('tanggal', '<=', $v))
            ->when($request->kategori_id, fn ($q, $v) => $q->whereHas('barang', fn ($b) => $b->where('kategori_id', $v)))
            ->when($request->nama_barang, fn ($q, $v) => $q->whereHas('barang', fn ($b) => $b->where('nama_barang', 'like', "%{$v}%")))
            ->when($request->boolean('stok_rendah'), fn ($q) => $q->whereHas('barang', fn ($b) => $b->whereColumn('stok_harian.stok_sisa', '<=', 'barang.stok_minimum')))
            ->latest('tanggal')
            ->get();

        return view('stok-harian.riwayat', [
            'stokHarians' => $stokHarians,
            'kategoris' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }
}
