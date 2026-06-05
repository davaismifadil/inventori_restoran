@extends('layouts.app')
@section('title', 'Laporan Stok')
@section('content')
<div class="card border-0 shadow-sm mb-3 no-print"><div class="card-body">
<form class="row g-2">
    <div class="col-md-2"><label class="form-label">Tanggal Awal</label><input type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}" class="form-control"></div>
    <div class="col-md-2"><label class="form-label">Tanggal Akhir</label><input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="form-control"></div>
    <div class="col-md-3"><label class="form-label">Kategori</label><select name="kategori_id" class="form-select"><option value="">Semua</option>@foreach($kategoris as $kategori)<option value="{{ $kategori->id }}" @selected(request('kategori_id') == $kategori->id)>{{ $kategori->nama_kategori }}</option>@endforeach</select></div>
    <div class="col-md-3"><label class="form-label">Barang</label><select name="barang_id" class="form-select"><option value="">Semua</option>@foreach($barangs as $barang)<option value="{{ $barang->id }}" @selected(request('barang_id') == $barang->id)>{{ $barang->nama_barang }}</option>@endforeach</select></div>
    <div class="col-md-2 d-flex align-items-end gap-2"><button class="btn btn-outline-primary">Filter</button><button type="button" onclick="window.print()" class="btn btn-outline-success">Cetak</button></div>
    <div class="col-12"><button type="button" class="btn btn-sm btn-outline-secondary" disabled>Export PDF</button> <button type="button" class="btn btn-sm btn-outline-secondary" disabled>Export Excel</button></div>
</form>
</div></div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-white fw-semibold">Laporan Stok</div>
    <div class="table-responsive"><table class="table table-bordered mb-0">
        <thead><tr><th>Tanggal</th><th>Barang</th><th>Kategori</th><th>Awal</th><th>Masuk</th><th>Terpakai</th><th>Sisa</th><th>Satuan</th></tr></thead>
        <tbody>@forelse($stokHarians as $stok)<tr><td>{{ $stok->tanggal->format('d/m/Y') }}</td><td>{{ $stok->barang->nama_barang }}</td><td>{{ $stok->barang->kategori->nama_kategori }}</td><td>{{ number_format($stok->stok_awal, 2) }}</td><td>{{ number_format($stok->barang_masuk, 2) }}</td><td>{{ number_format($stok->barang_terpakai, 2) }}</td><td>{{ number_format($stok->stok_sisa, 2) }}</td><td>{{ $stok->barang->satuan }}</td></tr>@empty<tr><td colspan="8" class="text-center text-muted">Tidak ada data.</td></tr>@endforelse</tbody>
    </table></div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Stok Rendah</div>
            <div class="table-responsive"><table class="table table-striped mb-0">
                <thead><tr><th>Barang</th><th>Sisa</th><th>Minimum</th></tr></thead>
                <tbody>@forelse($stokRendah as $stok)<tr><td>{{ $stok->barang->nama_barang }}</td><td>{{ number_format($stok->stok_sisa, 2) }}</td><td>{{ number_format($stok->barang->stok_minimum, 2) }}</td></tr>@empty<tr><td colspan="3" class="text-center text-muted">Tidak ada stok rendah.</td></tr>@endforelse</tbody>
            </table></div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Pemakaian Barang Terbanyak</div>
            <div class="table-responsive"><table class="table table-striped mb-0">
                <thead><tr><th>Barang</th><th>Kategori</th><th>Total Terpakai</th><th>Satuan</th></tr></thead>
                <tbody>@forelse($pemakaianTerbanyak as $stok)<tr><td>{{ $stok->barang->nama_barang }}</td><td>{{ $stok->barang->kategori->nama_kategori }}</td><td>{{ number_format($stok->total_terpakai, 2) }}</td><td>{{ $stok->barang->satuan }}</td></tr>@empty<tr><td colspan="4" class="text-center text-muted">Tidak ada data.</td></tr>@endforelse</tbody>
            </table></div>
        </div>
    </div>
</div>
@endsection
