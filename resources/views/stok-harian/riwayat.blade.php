@extends('layouts.app')
@section('title', 'Riwayat Stok Harian')
@section('content')
<div class="card border-0 shadow-sm mb-3 no-print"><div class="card-body">
<form class="row g-2">
    <div class="col-md-2"><label class="form-label">Tanggal Awal</label><input type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}" class="form-control"></div>
    <div class="col-md-2"><label class="form-label">Tanggal Akhir</label><input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="form-control"></div>
    <div class="col-md-3"><label class="form-label">Kategori</label><select name="kategori_id" class="form-select"><option value="">Semua</option>@foreach($kategoris as $kategori)<option value="{{ $kategori->id }}" @selected(request('kategori_id') == $kategori->id)>{{ $kategori->nama_kategori }}</option>@endforeach</select></div>
    <div class="col-md-2"><label class="form-label">Nama Barang</label><input name="nama_barang" value="{{ request('nama_barang') }}" class="form-control"></div>
    <div class="col-md-1 d-flex align-items-end"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="stok_rendah" value="1" @checked(request('stok_rendah'))><label class="form-check-label">Rendah</label></div></div>
    <div class="col-md-2 d-flex align-items-end gap-2"><button class="btn btn-outline-primary">Filter</button><a href="{{ route('stok-harian.riwayat') }}" class="btn btn-outline-secondary">Reset</a></div>
</form>
</div></div>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-striped mb-0">
<thead><tr><th>Tanggal</th><th>Nama Barang</th><th>Kategori</th><th>Stok Awal</th><th>Masuk</th><th>Terpakai</th><th>Sisa</th><th>Satuan</th><th>Catatan</th></tr></thead>
<tbody>
@forelse($stokHarians as $stok)
<tr>
    <td>{{ $stok->tanggal->format('d/m/Y') }}</td>
    <td>{{ $stok->barang->nama_barang }}</td>
    <td>{{ $stok->barang->kategori->nama_kategori }}</td>
    <td>{{ number_format($stok->stok_awal, 2) }}</td>
    <td>{{ number_format($stok->barang_masuk, 2) }}</td>
    <td>{{ number_format($stok->barang_terpakai, 2) }}</td>
    <td><span class="badge text-bg-{{ $stok->stok_sisa <= $stok->barang->stok_minimum ? 'danger' : 'success' }}">{{ number_format($stok->stok_sisa, 2) }}</span></td>
    <td>{{ $stok->barang->satuan }}</td>
    <td>{{ $stok->catatan }}</td>
</tr>
@empty
<tr><td colspan="9" class="text-center text-muted">Tidak ada data.</td></tr>
@endforelse
</tbody></table></div></div>
@endsection
