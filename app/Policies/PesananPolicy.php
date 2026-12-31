<?php

namespace App\Policies;

use App\Enums\StatusPesanan;
use App\Models\Pesanan;
use App\Models\User;

class PesananPolicy
{
    public function view(User $user, Pesanan $pesanan): bool
    {
        return $user->adalahAdmin() || $pesanan->user_id === $user->id;
    }

    public function batalkan(User $user, Pesanan $pesanan): bool
    {
        return $this->view($user, $pesanan) && $pesanan->status === StatusPesanan::Menunggu;
    }
}
