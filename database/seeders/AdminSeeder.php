<?php

namespace Database\Seeders;

use App\Enums\Peran;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin Katalog', 'password' => 'rahasia123'],
        );

        $admin->peran = Peran::Admin;
        $admin->email_verified_at ??= now();
        $admin->save();
    }
}
