<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        return view('profil', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user)],
        ], [
            'required' => ':Attribute wajib diisi.',
            'max' => ':Attribute maksimal :max karakter.',
            'email' => 'Format email belum benar.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
        ], [
            'name' => 'nama',
        ]);

        $user->fill($data);
        $emailBerubah = $user->isDirty('email');

        if ($emailBerubah) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($emailBerubah) {
            $user->sendEmailVerificationNotification();
        }

        return back()->with('sukses', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'password_lama' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ], [
            'required' => ':Attribute wajib diisi.',
            'current_password' => 'Password lama salah.',
            'password.min' => 'Password baru minimal :min karakter.',
            'password.confirmed' => 'Kedua password baru belum sama.',
        ], [
            'password_lama' => 'password lama',
            'password' => 'password baru',
        ]);

        $request->user()->update(['password' => $data['password']]);
        $request->session()->regenerate();

        return back()->with('sukses', 'Password berhasil diganti.');
    }
}
