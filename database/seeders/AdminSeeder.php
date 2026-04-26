<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            [
                'name' => 'Registrar Admin',
                'email' => 'registrar@gmail.com',
                'assigned_office' => 'registrar',
            ],
            [
                'name' => 'Nurse Admin',
                'email' => 'nurse@gmail.com',
                'assigned_office' => 'nurse',
            ],
            [
                'name' => 'Guidance Admin',
                'email' => 'guidance@gmail.com',
                'assigned_office' => 'guidance',
            ],
            [
                'name' => 'Accounting Admin',
                'email' => 'accounting@gmail.com',
                'assigned_office' => 'accounting',
            ],
            [
                'name' => 'GSO Admin',
                'email' => 'gso@gmail.com',
                'assigned_office' => 'gso',
            ],
            [
                'name' => 'Library Admin',
                'email' => 'library@gmail.com',
                'assigned_office' => 'library',
            ],
            [
                'name' => 'IT Office Admin',
                'email' => 'it@gmail.com',
                'assigned_office' => 'it_office',
            ],
            [
                'name' => 'ICS Admin',
                'email' => 'ics@gmail.com',
                'assigned_office' => 'ics',
            ],
            [
                'name' => 'Scholarship Admin',
                'email' => 'scholarship@gmail.com',
                'assigned_office' => 'scholarship',
            ],
            [
                'name' => 'President Admin',
                'email' => 'president@gmail.com',
                'assigned_office' => 'president',
            ],
            [
                'name' => 'VP Academic Admin',
                'email' => 'vp@gmail.com',
                'assigned_office' => 'vp_academic',
            ],
            [
                'name' => 'Graduate Studies Office Admin',
                'email' => 'graduatestudies@gmail.com',
                'assigned_office' => 'graduate_studies',
            ],
        ];

        foreach ($admins as $admin) {
            User::updateOrCreate(
                ['email' => $admin['email']],
                [
                    'name' => $admin['name'],
                    'password' => Hash::make('password'),
                    'role' => 'admin',
                    'assigned_office' => $admin['assigned_office'],
                    'is_core_admin' => 0,
                ]
            );
        }
    }
}