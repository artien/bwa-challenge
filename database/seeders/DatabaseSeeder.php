<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['admin@teduh.test', 'Admin Demo', UserRole::Admin],
            ['manajer@teduh.test', 'Manajer Demo', UserRole::Manager],
            ['pemilik@teduh.test', 'Pemilik Demo', UserRole::Owner],
        ];

        foreach ($accounts as [$email, $name, $role]) {
            User::updateOrCreate(['email' => $email], [
                'name' => $name,
                'password' => config('demo.password'),
                'role' => $role,
            ]);
        }
    }
}
