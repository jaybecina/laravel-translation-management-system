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
        // User::factory(10)->create();

        // Create 1 admin user
        \App\Models\User::firstOrCreate(
            [ 'email' => 'admin@admin.com' ],
            [
                'name' => 'Admin User',
                'email_verified_at' => now(),
                'password' => bcrypt('adminpassword'),
                'remember_token' => \Str::random(10),
                // Add role/flag if your User model supports it
            ]
        );

        // Create 1 ordinary user
        \App\Models\User::firstOrCreate(
            [ 'email' => 'user@user.com' ],
            [
                'name' => 'Ordinary User',
                'email_verified_at' => now(),
                'password' => bcrypt('userpassword'),
                'remember_token' => \Str::random(10),
            ]
        );

    // Seed 1000 translations for testing
    \App\Models\Translation::factory(1000)->create();
    }
}
