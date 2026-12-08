<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Seed the application's initial Super Admin.
     */
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'admin@ccperformance.com',
            ],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('ChangeMe@12345'),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );
    }
}