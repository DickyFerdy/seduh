<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Admin Seduh',
                'email' => 'admin@example.com',
                'phone' => '081200000001',
                'role' => UserRole::Admin,
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'phone' => '081234567890',
                'role' => UserRole::Customer,
            ],
            [
                'name' => 'Siti Rahmawati',
                'email' => 'siti@example.com',
                'phone' => '081298765432',
                'role' => UserRole::Customer,
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::firstOrNew(['email' => $account['email']]);
            $user->forceFill([
                'name' => $account['name'],
                'phone' => $account['phone'],
                'role' => $account['role'],
                'password' => 'password',
                'email_verified_at' => now(),
            ])->save();
        }
    }
}
