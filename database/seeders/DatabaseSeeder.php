<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * Creates a default admin user and populates group members.
     */
    public function run(): void
    {
        // Create default admin user for login
        User::updateOrCreate(
            ['email' => 'admin@cloud.com'],
            [
                'name'     => 'Admin',
                'password' => bcrypt('password'),
            ]
        );

        // Seed group members
        $this->call(MemberSeeder::class);
    }
}
