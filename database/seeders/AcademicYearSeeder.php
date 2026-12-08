<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AcademicYearSeeder extends Seeder
{
    public function run(): void
    {
        $years = [
            [
                'name' => '2024-25',
                'start_date' => '2024-10-01',
                'end_date' => '2025-09-30',
            ],
            [
                'name' => '2025-26',
                'start_date' => '2025-10-01',
                'end_date' => '2026-09-30',
            ],
            [
                'name' => '2026-27',
                'start_date' => '2026-10-01',
                'end_date' => '2027-09-30',
            ],
        ];

        foreach ($years as $year) {
            DB::table('academic_years')->updateOrInsert(
                ['name' => $year['name']],
                [
                    'start_date' => $year['start_date'],
                    'end_date' => $year['end_date'],
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
