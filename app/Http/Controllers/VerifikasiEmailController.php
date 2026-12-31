<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

class VerifikasiEmailController extends Controller
{
    public function create(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('buku.index');
        }

        return view('auth.verifikasi-email');
    }

    public function store(Request $request)
    {
        if (! $request->user()->hasVerifiedEmail()) {
            $request->user()->sendEmailVerificationNotification();
        }

        return back()->with('sukses', 'Email verifikasi sudah dikirim.');
    }

    public function update(EmailVerificationRequest $request)
    {
        $request->fulfill();

        return redirect()->intended(route('buku.index'))->with('sukses', 'Emailmu sudah terverifikasi.');
    }
}
