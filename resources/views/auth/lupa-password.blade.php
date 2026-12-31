@extends('layouts.app')

@section('judul', 'Lupa Password')

@section('isi')
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <form action="{{ route('password.email') }}" method="POST" class="card card-body shadow-sm" novalidate>
                @csrf
                <h1 class="h3 mb-3">Lupa Password</h1>
                <p class="text-secondary">Tulis email akunmu. Kami kirim link untuk membuat password baru.</p>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" class="form-control @error('email') is-invalid @enderror">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Kirim link</button>
                <p class="text-center mt-3 mb-0"><a href="{{ route('login') }}">Kembali ke login</a></p>
            </form>
        </div>
    </div>
@endsection
