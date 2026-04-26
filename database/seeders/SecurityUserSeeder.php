<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SecurityUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    \App\Models\User::updateOrCreate(
        ['email' => 'security@example.com'],
        [
            'name' => 'Security User',
            'password' => bcrypt('password'),
            'role' => 'security_guard'
        ]
    );
}
}
