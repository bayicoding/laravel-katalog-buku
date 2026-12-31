<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as AturanPassword;

class LupaPasswordController extends Controller
{
    public function create()
    {
        return view('auth.lupa-password');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email'],
        ], [
            'required' => 'Email wajib diisi.',
            'email' => 'Format email belum benar.',
        ]);

        Password::sendResetLink($data);

        return back()->with('sukses', 'Kalau email itu terdaftar, link untuk membuat password baru sudah kami kirim.');
    }

    public function edit(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'confirmed', AturanPassword::min(8)],
        ], [
            'required' => ':Attribute wajib diisi.',
            'email' => 'Format email belum benar.',
            'password.min' => 'Password minimal :min karakter.',
            'password.confirmed' => 'Kedua password belum sama.',
        ]);

        $hasil = Password::reset($data, function ($user, $password) {
            $user->password = $password;
            $user->setRememberToken(Str::random(60));
            $user->save();

            event(new PasswordReset($user));
        });

        if ($hasil !== Password::PasswordReset) {
            return back()
                ->withErrors(['email' => 'Link ini salah atau sudah kedaluwarsa. Minta link baru.'])
                ->onlyInput('email');
        }

        return redirect()->route('login')->with('sukses', 'Password berhasil diganti. Silakan login.');
    }
}
