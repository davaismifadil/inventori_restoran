@extends('layouts.app')
@section('title', 'Input Stok Hari Ini')
@section('content')
<div class="card border-0 shadow-sm mb-3 no-print">
    <div class="card-body">
        <form method="GET" action="{{ route('stok-harian.input') }}" class="row g-2">
            <div class="col-md-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control" required>
            </div>
            <div class="col-md-2 d-flex align-items-end"><button class="btn btn-outline-primary">Tampilkan</button></div>
        </form>
    </div>
</div>

<form method="POST" action="{{ route('stok-harian.simpan') }}">
    @csrf
    <input type="hidden" name="tanggal" value="{{ $tanggal }}">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">Input Stok Tanggal {{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}</div>
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Barang</th><th>Satuan</th><th style="min-width:140px">Stok Awal</th><th style="min-width:140px">Barang Masuk</th><th style="min-width:140px">Barang Terpakai</th><th style="min-width:140px">Stok Sisa</th><th style="min-width:220px">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($barangs as $index => $barang)
                    @php
                        $stok = $stokByBarang->get($barang->id);
                        $awal = old("stok.$index.stok_awal", $stok->stok_awal ?? $stokTerakhir->get($barang->id)?->stok_sisa ?? 0);
                        $masuk = old("stok.$index.barang_masuk", $stok->barang_masuk ?? 0);
                        $terpakai = old("stok.$index.barang_terpakai", $stok->barang_terpakai ?? 0);
                        $sisa = (float) $awal + (float) $masuk - (float) $terpakai;
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $barang->nama_barang }}</strong><br>
                            <span class="text-muted small">{{ $barang->kategori->nama_kategori }}</span>
                            <input type="hidden" name="stok[{{ $index }}][barang_id]" value="{{ $barang->id }}">
                        </td>
                        <td>{{ $barang->satuan }}</td>
                        <td><input type="number" step="0.01" min="0" name="stok[{{ $index }}][stok_awal]" value="{{ $awal }}" class="form-control stok-input" required></td>
                        <td><input type="number" step="0.01" min="0" name="stok[{{ $index }}][barang_masuk]" value="{{ $masuk }}" class="form-control stok-input" required></td>
                        <td><input type="number" step="0.01" min="0" name="stok[{{ $index }}][barang_terpakai]" value="{{ $terpakai }}" class="form-control stok-input" required></td>
                        <td><input type="number" step="0.01" value="{{ $sisa }}" class="form-control stok-sisa" readonly></td>
                        <td><input name="stok[{{ $index }}][catatan]" value="{{ old("stok.$index.catatan", $stok->catatan ?? '') }}" class="form-control"></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Belum ada data barang.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white no-print">
            <button class="btn btn-primary">Simpan Semua Stok</button>
        </div>
    </div>
</form>

<script>
document.querySelectorAll('tr').forEach(function (row) {
    const inputs = row.querySelectorAll('.stok-input');
    const sisa = row.querySelector('.stok-sisa');
    if (!sisa) return;
    const hitung = function () {
        const awal = parseFloat(inputs[0].value || 0);
        const masuk = parseFloat(inputs[1].value || 0);
        const terpakai = parseFloat(inputs[2].value || 0);
        sisa.value = (awal + masuk - terpakai).toFixed(2);
    };
    inputs.forEach(input => input.addEventListener('input', hitung));
});
</script>
@endsection
