<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Lecturer 1 (Dr. Ahmad Hassan) — non-CTU courses only
        $lecturer1Courses = [
            ['CSC402', 'PROGRAMMING I', 'Introduction to basic programming concepts and logic.'],
            ['CSC413', 'INTRODUCTION TO INTERACTIVE MULTIMEDIA', 'Fundamentals of multimedia elements and interactive design.'],
            ['CSC429', 'COMPUTER ORGANIZATION AND ARCHITECTURE', 'Hardware components and system architecture principles.'],
            ['HBU111', 'NATIONAL KESATRIA I', 'Co-curricular activity focusing on discipline and leadership.'],
            ['ITT400', 'INTRODUCTION TO DATA COMMUNICATION AND NETWORKING', 'Basics of data transmission and network models.'],
        ];

        // Lecturer 2 (Prof. Siti Nur) — CTU courses ONLY
        $lecturer2Courses = [
            ['CTU552', 'PHILOSOPHY AND CURRENT ISSUES', 'Study of philosophy and contemporary national/global issues.'],
        ];

        // Lecturer 3 (Dr. Rahmat Ismail) — non-CTU courses only
        $lecturer3Courses = [
            ['MAT406', 'FOUNDATION MATHEMATICS', 'Fundamental mathematical concepts for computer science.'],
            ['CSC404', 'PROGRAMMING II', 'Advanced programming concepts and data structures.'],
            ['CSC520', 'PRINCIPLES OF OPERATING SYSTEMS', 'Core concepts of OS, processes, and memory management.'],
            ['CSC574', 'DYNAMIC WEB APPLICATION DEVELOPMENT', 'Creating interactive and dynamic web applications.'],
            ['HBU121', 'NATIONAL KESATRIA II', 'Continuation of Kesatria co-curricular program.'],
            ['ICT450', 'DATABASE DESIGN AND DEVELOPMENT', 'Principles of relational databases and SQL.'],
            ['MAT421', 'CALCULUS I', 'Limits, derivatives, and integrals for computing applications.'],
            ['STA416', 'APPLIED PROBABILITY AND STATISTICS', 'Statistical methods and probability theory.'],
            ['CSC435', 'OBJECT-ORIENTED PROGRAMMING', 'Paradigm of OOP using classes and objects.'],
        ];

        $assignments = [
            1 => $lecturer1Courses,
            2 => $lecturer2Courses,
            3 => $lecturer3Courses,
        ];

        foreach ($assignments as $lecturerId => $courses) {
            foreach ($courses as [$code, $name, $description]) {
                Course::updateOrCreate(
                    ['code' => $code],
                    [
                        'name' => $name,
                        'description' => $description,
                        'lecturer_id' => $lecturerId,
                        'max_marks' => 100,
                    ]
                );
            }
        }
    }
}
