<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        $barangs = Barang::with('kategori')
            ->when($request->kategori_id, fn ($q, $v) => $q->where('kategori_id', $v))
            ->when($request->nama_barang, fn ($q, $v) => $q->where('nama_barang', 'like', "%{$v}%"))
            ->latest()
            ->get();

        return view('barang.index', $this->refs() + compact('barangs'));
    }

    public function create(): View
    {
        return view('barang.create', $this->refs());
    }

    public function store(Request $request): RedirectResponse
    {
        Barang::create($this->validated($request));

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang): View
    {
        return view('barang.edit', $this->refs() + compact('barang'));
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $barang->update($this->validated($request, $barang));

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        $barang->delete();

        return back()->with('success', 'Barang berhasil dihapus.');
    }

    private function refs(): array
    {
        return [
            'kategoris' => Kategori::orderBy('nama_kategori')->get(),
            'satuanList' => ['kg', 'gram', 'liter', 'botol', 'pack', 'pcs', 'butir', 'tabung', 'sachet'],
        ];
    }

    private function validated(Request $request, ?Barang $barang = null): array
    {
        return $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'kode_barang' => ['required', 'string', 'max:255', Rule::unique('barang')->ignore($barang)],
            'nama_barang' => ['required', 'string', 'max:255'],
            'satuan' => ['required', 'string', 'max:100'],
            'stok_minimum' => ['required', 'numeric', 'min:0'],
            'lokasi_penyimpanan' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);
    }
}
