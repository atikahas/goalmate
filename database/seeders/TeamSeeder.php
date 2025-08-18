<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a manager user
        $manager = User::firstOrCreate(
            ['email' => 'manager@gmail.com'],
            [
                'name' => 'Team Manager',
                'password' => Hash::make('manager123'),
                'email_verified_at' => now(),
            ]
        );

        $teams = [
            [
                'name' => 'Kedah Hawks',
                'logo' => 'teams/kedah-hawks.png',
                'description' => 'A professional football team based in Alor Setar, Kedah. Known for their strong defense and passionate fan base.',
                'sport_type' => 'Football',
                'region' => 'Kedah',
                'manager_id' => $manager->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Selangor Tigers',
                'logo' => 'teams/selangor-tigers.png',
                'description' => 'One of the most successful football teams in Malaysia with a rich history and multiple championship titles.',
                'sport_type' => 'Football',
                'region' => 'Selangor',
                'manager_id' => $manager->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Penang Panthers',
                'logo' => 'teams/penang-panthers.png',
                'description' => 'A rising team from Penang known for their fast-paced playing style and young talented players.',
                'sport_type' => 'Football',
                'region' => 'Penang',
                'manager_id' => $manager->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Johor Southern Tigers',
                'logo' => 'teams/johor-tigers.png',
                'description' => 'The pride of Johor with a strong fan base and modern football facilities. Multiple-time league champions.',
                'sport_type' => 'Football',
                'region' => 'Johor',
                'manager_id' => $manager->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Kuala Lumpur City FC',
                'logo' => 'teams/kl-city.png',
                'description' => 'Representing the capital city, known for their technical style of play and development of young talents.',
                'sport_type' => 'Football',
                'region' => 'Kuala Lumpur',
                'manager_id' => $manager->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Create storage directory if it doesn't exist
        if (!Storage::exists('public/teams')) {
            Storage::makeDirectory('public/teams');
        }

        foreach ($teams as $team) {
            Team::updateOrCreate(
                ['name' => $team['name']],
                $team
            );
        }
    }
}
