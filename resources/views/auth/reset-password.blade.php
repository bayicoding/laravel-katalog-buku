@extends('layouts.app')

@section('judul', 'Password Baru')

@section('isi')
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <form action="{{ route('password.update') }}" method="POST" class="card card-body shadow-sm" novalidate>
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <h1 class="h3 mb-3">Password Baru</h1>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" class="form-control @error('email') is-invalid @enderror">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password baru</label>
                    <input type="password" id="password" name="password" autocomplete="new-password" class="form-control @error('password') is-invalid @enderror">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Ulangi password baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Simpan password</button>
            </form>
        </div>
    </div>
@endsection
