<?php

namespace Database\Seeders;

use App\Models\ClassGroup;
use Illuminate\Database\Seeder;

class StudentEnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Enroll students in classes
        // Digital Forensics - Class A (ID 1)
        ClassGroup::find(1)->students()->attach([4, 5, 6]);

        // Digital Forensics - Class B (ID 2)
        ClassGroup::find(2)->students()->attach([7, 8]);

        // Back-end Technology - Class A (ID 3)
        ClassGroup::find(3)->students()->attach([4, 5]);

        // Back-end Technology - Class B (ID 4)
        ClassGroup::find(4)->students()->attach([6, 7, 8]);

        // Network Design - Class A (ID 5)
        ClassGroup::find(5)->students()->attach([4, 5, 6, 7, 8]);
    }
}
