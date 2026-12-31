@extends('layouts.app')

@section('judul', 'Daftar Buku')

@section('isi')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Daftar Buku</h1>
        @can('create', App\Models\Buku::class)
            <a href="{{ route('buku.create') }}" class="btn btn-primary">Tambah Buku</a>
        @endcan
    </div>

    <form action="{{ route('buku.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-md">
            <input type="search" name="kata" value="{{ request('kata') }}" placeholder="Cari judul atau penulis" aria-label="Kata pencarian" class="form-control">
        </div>
        <div class="col-md-3">
            <select name="kategori" aria-label="Kategori" class="form-select">
                <option value="">Semua kategori</option>
                @foreach ($daftarKategori as $kategori)
                    <option value="{{ $kategori->id }}" @selected(request('kategori') == $kategori->id)>{{ $kategori->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="urut" aria-label="Urutan" class="form-select">
                @foreach (['terbaru' => 'Terbaru', 'judul' => 'Judul A-Z', 'termurah' => 'Termurah', 'termahal' => 'Termahal'] as $nilai => $teks)
                    <option value="{{ $nilai }}" @selected(request('urut') === $nilai)>{{ $teks }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-auto">
            <button type="submit" class="btn btn-primary">Cari</button>
            <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Sampul</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarBuku as $buku)
                        <tr>
                            <td>
                                @if ($buku->sampul)
                                    <img src="{{ asset('storage/'.$buku->sampul) }}" alt="Sampul {{ $buku->judul }}" width="50" class="rounded">
                                @else
                                    <span class="text-secondary">-</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $buku->judul }}</strong><br>
                                <small class="text-secondary">{{ $buku->penulis->pluck('nama')->join(', ') }}, {{ $buku->tahun_terbit }}</small>
                            </td>
                            <td><span class="badge text-bg-info">{{ $buku->kategori->nama }}</span></td>
                            <td>Rp{{ number_format($buku->harga, 0, ',', '.') }}</td>
                            <td>
                                @if ($buku->stok > 0)
                                    {{ $buku->stok }}
                                @else
                                    <span class="badge text-bg-secondary">Habis</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('buku.show', $buku) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                @can('update', $buku)
                                    <a href="{{ route('buku.edit', $buku) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                @endcan
                                @can('delete', $buku)
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#hapus-{{ $buku->id }}">Hapus</button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-5">Tidak ada buku yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $daftarBuku->links() }}</div>

    @foreach ($daftarBuku as $buku)
        @can('delete', $buku)
            <div class="modal fade" id="hapus-{{ $buku->id }}" tabindex="-1" aria-labelledby="judul-hapus-{{ $buku->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title h5" id="judul-hapus-{{ $buku->id }}">Hapus buku?</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <strong>{{ $buku->judul }}</strong> akan dihapus dan tidak bisa dikembalikan.
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <form action="{{ route('buku.destroy', $buku) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Ya, hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endcan
    @endforeach
@endsection
