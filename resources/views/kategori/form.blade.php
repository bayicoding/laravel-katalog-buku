@extends('layouts.app')

@section('judul', $kategori->exists ? 'Edit Kategori' : 'Tambah Kategori')

@section('isi')
    <h1 class="h3 mb-3">{{ $kategori->exists ? 'Edit Kategori' : 'Tambah Kategori' }}</h1>

    <form action="{{ $kategori->exists ? route('kategori.update', $kategori) : route('kategori.store') }}" method="POST" class="card card-body shadow-sm">
        @csrf
        @if ($kategori->exists)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="nama" class="form-label">Nama kategori</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $kategori->nama) }}" class="form-control @error('nama') is-invalid @enderror">
            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-link">Batal</a>
        </div>
    </form>
@endsection
