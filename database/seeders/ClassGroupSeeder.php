<?php

namespace Database\Seeders;

use App\Models\ClassGroup;
use Illuminate\Database\Seeder;

class ClassGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Classes for Digital Forensics (ITT593)
        ClassGroup::create([
            'course_id' => 1,
            'class_code' => 'RCDCS2515A',
            'capacity' => 30,
        ]);

        ClassGroup::create([
            'course_id' => 1,
            'class_code' => 'RCDCS2515B',
            'capacity' => 30,
        ]);

        // Classes for Back-end Technology (ITT626)
        ClassGroup::create([
            'course_id' => 2,
            'class_code' => 'RCDCS2622A',
            'capacity' => 25,
        ]);

        ClassGroup::create([
            'course_id' => 2,
            'class_code' => 'RCDCS2622B',
            'capacity' => 25,
        ]);

        // Classes for Network Design (ITT550)
        ClassGroup::create([
            'course_id' => 3,
            'class_code' => 'RCDCS2550A',
            'capacity' => 20,
        ]);
    }
}
