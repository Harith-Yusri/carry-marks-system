<?php

namespace Database\Seeders;

use App\Models\Mark;
use App\Models\Assessment;
use Illuminate\Database\Seeder;

class MarkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample marks data
        $marksData = [
            // Student 4 (Muhammad Ali) - Digital Forensics Class A
            [
                'assessment_id' => 1, // Task 1
                'student_id' => 4,
                'marks_obtained' => 5,
                'status' => 'graded',
            ],
            [
                'assessment_id' => 2, // Test 1
                'student_id' => 4,
                'marks_obtained' => 19,
                'status' => 'graded',
            ],
            [
                'assessment_id' => 3, // Test 2
                'student_id' => 4,
                'marks_obtained' => 19,
                'status' => 'graded',
            ],
            [
                'assessment_id' => 4, // Project 1
                'student_id' => 4,
                'marks_obtained' => null,
                'status' => 'pending',
            ],
            [
                'assessment_id' => 5, // Final Exam
                'student_id' => 4,
                'marks_obtained' => null,
                'status' => 'pending',
            ],

            // Student 5 (Nur Aisyah) - Digital Forensics Class A
            [
                'assessment_id' => 1, // Task 1
                'student_id' => 5,
                'marks_obtained' => 4.5,
                'status' => 'graded',
            ],
            [
                'assessment_id' => 2, // Test 1
                'student_id' => 5,
                'marks_obtained' => 18,
                'status' => 'graded',
            ],
            [
                'assessment_id' => 3, // Test 2
                'student_id' => 5,
                'marks_obtained' => 17.5,
                'status' => 'graded',
            ],

            // Student 6 (Raj Kumar) - Digital Forensics Class B
            [
                'assessment_id' => 6, // Task 1
                'student_id' => 6,
                'marks_obtained' => 5,
                'status' => 'graded',
            ],
            [
                'assessment_id' => 7, // Quiz 1
                'student_id' => 6,
                'marks_obtained' => 9,
                'status' => 'graded',
            ],
            [
                'assessment_id' => 8, // Test 1
                'student_id' => 6,
                'marks_obtained' => 20,
                'status' => 'graded',
            ],

            // Student 7 (Chen Wei) - Back-end Technology
            [
                'assessment_id' => 9, // Assignment 1
                'student_id' => 7,
                'marks_obtained' => 14,
                'status' => 'graded',
            ],
            [
                'assessment_id' => 10, // Midterm Test
                'student_id' => 7,
                'marks_obtained' => 24,
                'status' => 'graded',
            ],

            // Student 8 (Fatimah Zahrah) - Network Design
            [
                'assessment_id' => 12, // Lab Activity 1
                'student_id' => 8,
                'marks_obtained' => 20,
                'status' => 'graded',
            ],
            [
                'assessment_id' => 13, // Lab Activity 2
                'student_id' => 8,
                'marks_obtained' => 19,
                'status' => 'graded',
            ],
            [
                'assessment_id' => 14, // Quiz
                'student_id' => 8,
                'marks_obtained' => null,
                'status' => 'pending',
            ],
        ];

        foreach ($marksData as $mark) {
            Mark::create($mark);
        }
    }
}
