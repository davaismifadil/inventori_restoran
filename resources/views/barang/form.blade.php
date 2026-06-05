<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Kategori</label>
        <select name="kategori_id" class="form-select" required>
            <option value="">Pilih kategori</option>
            @foreach ($kategoris as $kategori)
                <option value="{{ $kategori->id }}" @selected(old('kategori_id', $barang->kategori_id ?? '') == $kategori->id)>{{ $kategori->nama_kategori }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3"><label class="form-label">Kode Barang</label><input name="kode_barang" class="form-control" value="{{ old('kode_barang', $barang->kode_barang ?? '') }}" required></div>
    <div class="col-md-3">
        <label class="form-label">Satuan</label>
        <select name="satuan" class="form-select" required>
            @foreach ($satuanList as $satuan)
                <option value="{{ $satuan }}" @selected(old('satuan', $barang->satuan ?? 'kg') === $satuan)>{{ $satuan }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6"><label class="form-label">Nama Barang</label><input name="nama_barang" class="form-control" value="{{ old('nama_barang', $barang->nama_barang ?? '') }}" required></div>
    <div class="col-md-3"><label class="form-label">Stok Minimum</label><input type="number" step="0.01" min="0" name="stok_minimum" class="form-control" value="{{ old('stok_minimum', $barang->stok_minimum ?? 0) }}" required></div>
    <div class="col-md-3"><label class="form-label">Lokasi Penyimpanan</label><input name="lokasi_penyimpanan" class="form-control" value="{{ old('lokasi_penyimpanan', $barang->lokasi_penyimpanan ?? '') }}"></div>
    <div class="col-12 mb-3"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $barang->keterangan ?? '') }}</textarea></div>
</div>
