<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ], [
            'required' => ':Attribute wajib diisi.',
            'email' => 'Format email belum benar.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'max' => ':Attribute maksimal :max karakter.',
            'password.min' => 'Password minimal :min karakter.',
            'password.confirmed' => 'Kedua password belum sama.',
        ], [
            'name' => 'nama',
        ]);

        $user = User::create($data);
        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('buku.index')->with('sukses', "Selamat datang, {$user->name}!");
    }
}
