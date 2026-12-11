<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL', 'admin@sipesan.local');
        $adminPassword = env('ADMIN_PASSWORD');

        if ($adminPassword && ! User::where('email', $adminEmail)->exists()) {
            User::create([
                'name' => 'Administrator SIPESAN',
                'email' => $adminEmail,
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);
        }
    }
}
