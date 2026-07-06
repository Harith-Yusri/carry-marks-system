<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Lecturers
        $lecturers = [
            [
                'name' => 'Dr. Ahmad Hassan',
                'id_number' => '101010',
                'email' => 'ahmad.hassan@uitm.edu.my',
            ],
            [
                'name' => 'Prof. Siti Nur',
                'id_number' => '101011',
                'email' => 'siti.nur@uitm.edu.my',
            ],
            [
                'name' => 'Dr. Rahmat Ismail',
                'id_number' => '101012',
                'email' => 'rahmat.ismail@uitm.edu.my',
            ],
        ];

        foreach ($lecturers as $lecturer) {
            User::updateOrCreate(
                ['id_number' => $lecturer['id_number']],
                [
                    'name' => $lecturer['name'],
                    'email' => $lecturer['email'],
                    'password' => Hash::make('password123'),
                    'role' => 'Lecturer',
                ]
            );
        }

        // Students: 60 per lecturer. This keeps 7 subjects per student while
        // keeping each 3-section course class below the 30-student capacity.
        // NOTE: user ids are auto-increment; we rely on id_number uniqueness.
        $studentFirstNames = [
            'Muhammad',
            'Nur',
            'Raj',
            'Chen',
            'Fatimah',
            'Aiman',
            'Syafiq',
            'Siti',
            'Zara',
            'Amir',
            'Ehsan',
            'Hafiz',
            'Irfan',
            'Aina',
            'Nabil',
            'Rina',
            'Khalid',
            'Alya',
            'Munira',
            'Daniel',
        ];

        $studentLastNames = [
            'Ali',
            'Aisyah',
            'Kumar',
            'Wei',
            'Zahrah',
            'Hussain',
            'Sulaiman',
            'Hassan',
            'Zulkifli',
            'Samsudin',
            'Ismail',
            'Khan',
            'Rahman',
            'Yusri',
            'Omar',
            'Abdullah',
            'Sani',
            'Salleh',
            'Hadi',
            'Noor',
        ];

        $lecturerIndexToIdNumber = [
            1 => '101010',
            2 => '101011',
            3 => '101012',
        ];

        $seededStudentIdNumbers = [];

        foreach ($lecturerIndexToIdNumber as $lecturerIndex => $lecturerIdNumber) {
            for ($i = 1; $i <= 60; $i++) {
                // deterministic id_number per lecturer
                // Example: 2025 + lecturerIndex + sequence => e.g. 20251001
                $idNumber = '2025' . $lecturerIndex . str_pad((string)$i, 3, '0', STR_PAD_LEFT);
                $seededStudentIdNumbers[] = $idNumber;

                $first = $studentFirstNames[($i - 1) % count($studentFirstNames)];
                $last = $studentLastNames[($i - 1) % count($studentLastNames)];

                User::updateOrCreate(
                    ['id_number' => $idNumber],
                    [
                        'name' => $first . ' ' . $last . ' (L' . $lecturerIndex . ')',
                        'email' => 'student.' . $idNumber . '@uitm.edu.my',
                        'password' => Hash::make('password123'),
                        'role' => 'Student',
                    ]
                );
            }
        }

        $extraStudentIds = User::query()
            ->where('role', 'Student')
            ->whereNotIn('id_number', $seededStudentIdNumbers)
            ->pluck('id');

        if ($extraStudentIds->isNotEmpty()) {
            DB::table('marks')->whereIn('student_id', $extraStudentIds)->delete();
            DB::table('class_group_student')->whereIn('student_id', $extraStudentIds)->delete();
            User::query()->whereIn('id', $extraStudentIds)->delete();
        }
    }
}
