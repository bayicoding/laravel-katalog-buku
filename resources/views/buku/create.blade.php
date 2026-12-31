@extends('layouts.app')

@section('judul', 'Tambah Buku')

@section('isi')
    <h1 class="h3 mb-3">Tambah Buku</h1>

    <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data" class="card card-body shadow-sm">
        @include('buku._form')
    </form>
@endsection
