@extends('layouts.app')

@section('judul', 'Profil')

@section('isi')
    <h1 class="h3 mb-3">Profil</h1>

    <div class="row g-3">
        <div class="col-lg-6">
            <form action="{{ route('profil.update') }}" method="POST" class="card card-body shadow-sm h-100" novalidate>
                @csrf
                @method('PUT')
                <h2 class="h5 mb-3">Data diri</h2>

                <div class="mb-3">
                    <label for="name" class="form-label">Nama</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" class="form-control @error('name') is-invalid @enderror">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" autocomplete="email" class="form-control @error('email') is-invalid @enderror">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div><button type="submit" class="btn btn-primary">Simpan profil</button></div>
            </form>
        </div>

        <div class="col-lg-6">
            <form action="{{ route('profil.password') }}" method="POST" class="card card-body shadow-sm h-100" novalidate>
                @csrf
                @method('PUT')
                <h2 class="h5 mb-3">Ganti password</h2>

                <div class="mb-3">
                    <label for="password_lama" class="form-label">Password lama</label>
                    <input type="password" id="password_lama" name="password_lama" autocomplete="current-password" class="form-control @error('password_lama') is-invalid @enderror">
                    @error('password_lama') <div class="invalid-feedback">{{ $message }}</div> @enderror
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

                <div><button type="submit" class="btn btn-primary">Ganti password</button></div>
            </form>
        </div>
    </div>
@endsection
