@csrf

<div class="mb-3">
    <label for="judul" class="form-label">Judul</label>
    <input type="text" id="judul" name="judul" value="{{ old('judul', $buku->judul) }}" class="form-control @error('judul') is-invalid @enderror">
    @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="kategori_id" class="form-label">Kategori</label>
        <select id="kategori_id" name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror">
            <option value="">Pilih kategori</option>
            @foreach ($daftarKategori as $kategori)
                <option value="{{ $kategori->id }}" @selected(old('kategori_id', $buku->kategori_id) == $kategori->id)>{{ $kategori->nama }}</option>
            @endforeach
        </select>
        @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="penulis" class="form-label">Penulis</label>
        <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $buku->penulis->pluck('nama')->join(', ')) }}" class="form-control @error('penulis') is-invalid @enderror">
        <div class="form-text">Lebih dari satu? Pisahkan dengan koma.</div>
        @error('penulis') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="tahun_terbit" class="form-label">Tahun terbit</label>
        <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" class="form-control @error('tahun_terbit') is-invalid @enderror">
        @error('tahun_terbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="harga" class="form-label">Harga (Rp)</label>
        <input type="number" id="harga" name="harga" value="{{ old('harga', $buku->harga) }}" class="form-control @error('harga') is-invalid @enderror">
        @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="stok" class="form-label">Stok</label>
        <input type="number" id="stok" name="stok" min="0" value="{{ old('stok', $buku->stok) }}" class="form-control @error('stok') is-invalid @enderror">
        @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label for="sampul" class="form-label">Sampul</label>
    @if ($buku->sampul)
        <img src="{{ asset('storage/'.$buku->sampul) }}" alt="Sampul saat ini" width="70" class="d-block rounded mb-2">
    @endif
    <input type="file" id="sampul" name="sampul" accept="image/*" class="form-control @error('sampul') is-invalid @enderror">
    @error('sampul') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('buku.index') }}" class="btn btn-link">Batal</a>
</div>
