@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    @foreach ([
        ['Total Kategori', $totalKategori, 'primary'],
        ['Total Barang', $totalBarang, 'success'],
        ['Stok Masuk Hari Ini', number_format($stokMasukHariIni, 2), 'info'],
        ['Stok Terpakai Hari Ini', number_format($stokTerpakaiHariIni, 2), 'warning'],
        ['Barang Stok Rendah', $jumlahStokRendah, 'danger'],
    ] as [$label, $value, $color])
        <div class="col-sm-6 col-xl">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">{{ $label }}</div>
                    <div class="h2 fw-semibold text-{{ $color }} mb-0">{{ $value }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Daftar Barang Stok Rendah</div>
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead><tr><th>Barang</th><th>Kategori</th><th>Stok Saat Ini</th><th>Minimum</th><th>Satuan</th></tr></thead>
                    <tbody>
                    @forelse ($stokRendah as $barang)
                        <tr>
                            <td>{{ $barang->nama_barang }}</td>
                            <td>{{ $barang->kategori->nama_kategori }}</td>
                            <td><span class="badge text-bg-danger">{{ number_format($barang->stok_terkini, 2) }}</span></td>
                            <td>{{ number_format($barang->stok_minimum, 2) }}</td>
                            <td>{{ $barang->satuan }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Tidak ada stok rendah.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Ringkasan Stok Hari Ini</div>
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead><tr><th>Barang</th><th>Awal</th><th>Masuk</th><th>Terpakai</th><th>Sisa</th></tr></thead>
                    <tbody>
                    @forelse ($stokHariIni as $stok)
                        <tr>
                            <td>{{ $stok->barang->nama_barang }}</td>
                            <td>{{ number_format($stok->stok_awal, 2) }}</td>
                            <td>{{ number_format($stok->barang_masuk, 2) }}</td>
                            <td>{{ number_format($stok->barang_terpakai, 2) }}</td>
                            <td>{{ number_format($stok->stok_sisa, 2) }} {{ $stok->barang->satuan }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Stok hari ini belum diinput.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
