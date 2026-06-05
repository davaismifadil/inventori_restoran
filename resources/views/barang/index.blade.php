@extends('layouts.app')
@section('title', 'Data Barang')
@section('content')
<div class="d-flex justify-content-between mb-3 no-print">
    <h2 class="h5 mb-0">Data Barang/Bahan Restoran</h2>
    <a href="{{ route('barang.create') }}" class="btn btn-primary">Tambah</a>
</div>
<div class="card border-0 shadow-sm mb-3 no-print"><div class="card-body">
    <form class="row g-2">
        <div class="col-md-3">
            <label class="form-label">Kategori</label>
            <select name="kategori_id" class="form-select">
                <option value="">Semua kategori</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" @selected(request('kategori_id') == $kategori->id)>{{ $kategori->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4"><label class="form-label">Nama Barang</label><input name="nama_barang" value="{{ request('nama_barang') }}" class="form-control"></div>
        <div class="col-md-3 d-flex align-items-end gap-2"><button class="btn btn-outline-primary">Filter</button><a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">Reset</a></div>
    </form>
</div></div>
<div class="card border-0 shadow-sm"><div class="table-responsive">
<table class="table table-striped mb-0">
    <thead><tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Satuan</th><th>Stok Minimum</th><th>Lokasi</th><th>Keterangan</th><th class="text-end no-print">Aksi</th></tr></thead>
    <tbody>
    @forelse ($barangs as $barang)
        <tr>
            <td>{{ $barang->kode_barang }}</td>
            <td>{{ $barang->nama_barang }}</td>
            <td>{{ $barang->kategori->nama_kategori }}</td>
            <td>{{ $barang->satuan }}</td>
            <td>{{ number_format($barang->stok_minimum, 2) }}</td>
            <td>{{ $barang->lokasi_penyimpanan }}</td>
            <td>{{ $barang->keterangan }}</td>
            <td class="text-end no-print">
                <a href="{{ route('barang.edit', $barang) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('barang.destroy', $barang) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
@endsection
