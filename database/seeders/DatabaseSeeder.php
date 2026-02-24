<?php

namespace Database\Seeders;

use App\Models\Project;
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

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Convenience demo project for local testing.
        Project::query()->firstOrCreate(
            ['name' => 'Demo SMS Project'],
            [
                'description' => 'Seeded project for local testing.',
                'provider' => 'fake',
                'api_key' => 'demo_api_key_change_me_please_1234567890',
            ],
        );
    }
}
