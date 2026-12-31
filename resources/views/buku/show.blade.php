@extends('layouts.app')

@section('judul', $buku->judul)

@section('isi')
    <div class="card shadow-sm">
        <div class="card-body row g-4">
            <div class="col-md-4">
                @if ($buku->sampul)
                    <img src="{{ asset('storage/'.$buku->sampul) }}" alt="Sampul {{ $buku->judul }}" class="img-fluid rounded">
                @else
                    <div class="bg-secondary-subtle rounded text-center text-secondary py-5">Tanpa sampul</div>
                @endif
            </div>
            <div class="col-md-8">
                <span class="badge text-bg-info mb-2">{{ $buku->kategori->nama }}</span>
                <h1 class="h2">{{ $buku->judul }}</h1>
                <p class="text-secondary">{{ $buku->penulis->pluck('nama')->join(', ', ' dan ') }}, terbit tahun {{ $buku->tahun_terbit }}</p>
                <p class="fs-4 fw-bold text-primary">Rp{{ number_format($buku->harga, 0, ',', '.') }}</p>
                <p>Stok: <strong>{{ $buku->stok > 0 ? $buku->stok : 'Habis' }}</strong></p>
                <p>{!! nl2br(e($buku->deskripsi)) !!}</p>
                <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">Kembali</a>
                @can('update', $buku)
                    <a href="{{ route('buku.edit', $buku) }}" class="btn btn-primary">Edit</a>
                @endcan
            </div>
        </div>
    </div>
@endsection
