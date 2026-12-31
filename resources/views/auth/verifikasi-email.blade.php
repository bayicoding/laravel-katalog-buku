@extends('layouts.app')

@section('judul', 'Verifikasi Email')

@section('isi')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card card-body shadow-sm">
                <h1 class="h3 mb-3">Periksa emailmu</h1>
                <p>Sebelum checkout, pastikan dulu <strong>{{ auth()->user()->email }}</strong> benar milikmu. Klik tombol di email yang kami kirim.</p>
                <p class="text-secondary">Belum ada emailnya? Periksa folder spam, atau kirim lagi.</p>

                <form action="{{ route('verification.send') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary">Kirim email verifikasi</button>
                </form>
            </div>
        </div>
    </div>
@endsection
