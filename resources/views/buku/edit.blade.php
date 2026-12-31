@extends('layouts.app')

@section('judul', 'Edit Buku')

@section('isi')
    <h1 class="h3 mb-3">Edit Buku</h1>

    <form action="{{ route('buku.update', $buku) }}" method="POST" enctype="multipart/form-data" class="card card-body shadow-sm">
        @method('PUT')
        @include('buku._form')
    </form>
@endsection
