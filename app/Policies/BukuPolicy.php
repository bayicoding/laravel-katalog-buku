<?php

namespace App\Policies;

use App\Models\Buku;
use App\Models\User;

class BukuPolicy
{
    public function create(User $user): bool
    {
        return $user->adalahAdmin();
    }

    public function update(User $user, Buku $buku): bool
    {
        return $user->adalahAdmin();
    }

    public function delete(User $user, Buku $buku): bool
    {
        return $user->adalahAdmin();
    }
}
