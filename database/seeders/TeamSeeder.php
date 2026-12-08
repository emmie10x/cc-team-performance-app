<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $teams = [
            'Engineering',
            'Management',
            'Law',
            'Media',
            'Design',
            'Inbound',
        ];

        foreach ($teams as $team) {
            DB::table('teams')->updateOrInsert(
                ['name' => $team],
                [
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
