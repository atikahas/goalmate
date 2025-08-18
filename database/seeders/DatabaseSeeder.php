<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\TeamSeeder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a test user
        User::firstOrCreate(
            ['email' => 'team@gmail.com'],
            [
                'name' => 'Test Team User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Call the TeamSeeder
        $this->call([
            TeamSeeder::class,
        ]);
    }
}
