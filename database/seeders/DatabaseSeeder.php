<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create an admin user if one does not already exist.
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'role' => 0,
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );

        // Create a test customer if one does not already exist.
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'role' => 1,
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
    }
}
