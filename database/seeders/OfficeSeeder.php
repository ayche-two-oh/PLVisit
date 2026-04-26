<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Office;

class OfficeSeeder extends Seeder
{
    public function run(): void
    {
        $offices = [

            // STUDENT CENTER BUILDING
            [
                'building' => 'Student Center Building',
                'floor_level' => 'Ground Floor',
                'office_name' => 'Incident Command System (ICS)',
                'assigned_office' => 'ics',
            ],
            [
                'building' => 'Student Center Building',
                'floor_level' => 'Ground Floor',
                'office_name' => "Nurse's Office",
                'assigned_office' => 'nurse',
            ],
            [
                'building' => 'Student Center Building',
                'floor_level' => '2nd Floor',
                'office_name' => "Registrar's Office (OUR)",
                'assigned_office' => 'registrar',
            ],
            [
                'building' => 'Student Center Building',
                'floor_level' => '2nd Floor',
                'office_name' => 'General Services Office (GSO)',
                'assigned_office' => 'gso',
            ],
            [
                'building' => 'Student Center Building',
                'floor_level' => '2nd Floor',
                'office_name' => 'Guidance Office',
                'assigned_office' => 'guidance',
            ],
            [
                'building' => 'Student Center Building',
                'floor_level' => '2nd Floor',
                'office_name' => 'Scholarship Office',
                'assigned_office' => 'scholarship',
            ],
            [
                'building' => 'Student Center Building',
                'floor_level' => '3rd Floor',
                'office_name' => 'Accounting Office',
                'assigned_office' => 'accounting',
            ],
            [
                'building' => 'Student Center Building',
                'floor_level' => '3rd Floor',
                'office_name' => 'Office of the President',
                'assigned_office' => 'president',
            ],
            [
                'building' => 'Student Center Building',
                'floor_level' => '3rd Floor',
                'office_name' => 'Vice President for Academic Office',
                'assigned_office' => 'vp_academic',
            ],
            [
                'building' => 'Student Center Building',
                'floor_level' => '4th Floor',
                'office_name' => 'Library',
                'assigned_office' => 'library',
            ],

            // CEIT BUILDING
            [
                'building' => 'College of Engineering and Information Technology Building',
                'floor_level' => '2nd Floor',
                'office_name' => 'IT Office',
                'assigned_office' => 'it_office',
            ],

            // CABA BUILDING
            [
                'building' => 'College of Accountancy and Business Administration Building',
                'floor_level' => 'Ground Floor',
                'office_name' => 'Graduate Studies Office',
                'assigned_office' => 'graduate_studies',
            ],
        ];

        foreach ($offices as $office) {
            Office::updateOrCreate(
                ['assigned_office' => $office['assigned_office']],
                $office
            );
        }
    }
}