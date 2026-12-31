@extends('layouts.app')

@section('judul', 'Akses ditolak')

@section('isi')
    <div class="text-center py-5">
        <p class="display-1 fw-bold text-primary mb-0">403</p>
        <h1 class="h3">Halaman ini bukan untukmu</h1>
        <p class="text-secondary">Akunmu belum punya izin untuk membukanya.</p>
        <a href="{{ route('buku.index') }}" class="btn btn-primary">Kembali ke daftar buku</a>
    </div>
@endsection
