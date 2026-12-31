@extends('layouts.app')

@section('judul', 'Login')

@section('isi')
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <form action="{{ route('login') }}" method="POST" class="card card-body shadow-sm" novalidate>
                @csrf
                <h1 class="h3 mb-3">Login</h1>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" class="form-control @error('email') is-invalid @enderror">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" autocomplete="current-password" class="form-control @error('password') is-invalid @enderror">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" id="ingat" name="ingat" value="1" class="form-check-input">
                    <label for="ingat" class="form-check-label">Ingat saya</label>
                </div>

                <button type="submit" class="btn btn-primary">Login</button>
                <p class="text-center mt-3 mb-1"><a href="{{ route('password.request') }}">Lupa password?</a></p>
                <p class="text-center mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
            </form>
        </div>
    </div>
@endsection
