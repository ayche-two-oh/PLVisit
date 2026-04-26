<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EmergencyRoute;

class EmergencyRouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $routes = [
            // Student Center Building
            [
                'building' => 'Student Center Building',
                'floor' => 'Ground',
                'image' => 'emergency-routes/STUD_1.png',
            ],
            [
                'building' => 'Student Center Building',
                'floor' => '2nd',
                'image' => 'emergency-routes/STUD_2.png',
            ],
            [
                'building' => 'Student Center Building',
                'floor' => '3rd',
                'image' => 'emergency-routes/STUD_3.png',
            ],
            [
                'building' => 'Student Center Building',
                'floor' => '4th',
                'image' => 'emergency-routes/STUD_4.png',
            ],
            [
                'building' => 'Student Center Building',
                'floor' => '5th',
                'image' => 'emergency-routes/STUD_5.png',
            ],

            // CABA Building
            [
                'building' => 'CABA Building',
                'floor' => 'Ground',
                'image' => 'emergency-routes/CABA_1.png',
            ],
            [
                'building' => 'CABA Building',
                'floor' => '2nd',
                'image' => 'emergency-routes/CABA_2.png',
            ],
            [
                'building' => 'CABA Building',
                'floor' => '3rd',
                'image' => 'emergency-routes/CABA_3.png',
            ],
            [
                'building' => 'CABA Building',
                'floor' => '4th',
                'image' => 'emergency-routes/CABA_4.png',
            ],
            [
                'building' => 'CABA Building',
                'floor' => '5th',
                'image' => 'emergency-routes/CABA_5.png',
            ],
            [
                'building' => 'CABA Building',
                'floor' => '6th',
                'image' => 'emergency-routes/CABA_6.png',
            ],

            // CEIT Building
            [
                'building' => 'CEIT Building',
                'floor' => 'Ground',
                'image' => 'emergency-routes/CEIT_1.png',
            ],
            [
                'building' => 'CEIT Building',
                'floor' => '2nd',
                'image' => 'emergency-routes/CEIT_2.png',
            ],
            [
                'building' => 'CEIT Building',
                'floor' => '3rd',
                'image' => 'emergency-routes/CEIT_3.png',
            ],
            [
                'building' => 'CEIT Building',
                'floor' => '4th',
                'image' => 'emergency-routes/CEIT_4.png',
            ],
            [
                'building' => 'CEIT Building',
                'floor' => '5th',
                'image' => 'emergency-routes/CEIT_5.png',
            ],
            [
                'building' => 'CEIT Building',
                'floor' => '6th',
                'image' => 'emergency-routes/CEIT_6.png',
            ],

            // COED Building
            [
                'building' => 'COED Building',
                'floor' => 'Ground',
                'image' => 'emergency-routes/COED_1.png',
            ],
            [
                'building' => 'COED Building',
                'floor' => '2nd',
                'image' => 'emergency-routes/COED_2.png',
            ],
            [
                'building' => 'COED Building',
                'floor' => '3rd',
                'image' => 'emergency-routes/COED_3.png',
            ],
            [
                'building' => 'COED Building',
                'floor' => '4th',
                'image' => 'emergency-routes/COED_4.png',
            ],
            [
                'building' => 'COED Building',
                'floor' => '5th',
                'image' => 'emergency-routes/COED_5.png',
            ],
        ];

        foreach ($routes as $route) {
            EmergencyRoute::updateOrCreate(
                [
                    'building' => $route['building'],
                    'floor' => $route['floor'],
                ],
                [
                    'image' => $route['image'],
                ]
            );
        }
    }
}
