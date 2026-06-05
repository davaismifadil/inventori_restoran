<div class="mb-3">
    <label class="form-label">Nama Kategori</label>
    <input name="nama_kategori" class="form-control" value="{{ old('nama_kategori', $kategori->nama_kategori ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Keterangan</label>
    <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $kategori->keterangan ?? '') }}</textarea>
</div>
