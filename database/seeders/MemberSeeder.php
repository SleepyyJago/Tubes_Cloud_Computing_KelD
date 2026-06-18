<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

/**
 * MemberSeeder
 * 
 * Seeds the members table with the 5 group members for the 
 * Cloud Computing final project.
 */
class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Populates the members table with group member data.
     */
    public function run(): void
    {
        $members = [
            [
                'name'         => 'Riftita Tasyakki',
                'nim'          => '102022300269',
                'role'         => 'Project Lead',
                'avatar_color' => '#afea00',
            ],
            [
                'name'         => 'Ananda Ahmad Fadhillah',
                'nim'          => '102022330170',
                'role'         => 'Frontend Developer',
                'avatar_color' => '#00d4ff',
            ],
            [
                'name'         => 'Syahdan Muhammad Arshaq',
                'nim'          => '102022300079',
                'role'         => 'Backend Developer',
                'avatar_color' => '#ff6b6b',
            ],
            [
                'name'         => 'Muhammad Rasyadan Agung Sedayu',
                'nim'          => '102022300312',
                'role'         => 'DevOps Engineer',
                'avatar_color' => '#ffd93d',
            ],
            [
                'name'         => 'Alvin Susanto',
                'nim'          => '102022300340',
                'role'         => 'Cloud Architect',
                'avatar_color' => '#c084fc',
            ],
        ];

        foreach ($members as $member) {
            Member::updateOrCreate(
                ['nim' => $member['nim']],
                $member
            );
        }
    }
}
