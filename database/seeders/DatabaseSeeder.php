<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_core_admin' => 1,
                'assigned_office' => null,
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Regular User',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        User::updateOrCreate(
            ['email' => 'security@example.com'],
            [
                'name' => 'Security User',
                'password' => Hash::make('password'),
                'role' => 'security_guard',
            ]
        );

        $this->call([
            OfficeSeeder::class,
            AdminSeeder::class,
            EmergencyRouteSeeder::class,
        ]);
    }
}