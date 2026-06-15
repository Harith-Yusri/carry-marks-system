<?php

namespace Database\Seeders;

use App\Models\Assessment;
use Illuminate\Database\Seeder;

class AssessmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Assessments for Digital Forensics - Class A (Class Group ID 1)
        Assessment::create([
            'class_group_id' => 1,
            'name' => 'Task 1',
            'type' => 'task',
            'weightage' => 5,
            'max_marks' => 5,
        ]);

        Assessment::create([
            'class_group_id' => 1,
            'name' => 'Test 1',
            'type' => 'test',
            'weightage' => 20,
            'max_marks' => 20,
        ]);

        Assessment::create([
            'class_group_id' => 1,
            'name' => 'Test 2',
            'type' => 'test',
            'weightage' => 20,
            'max_marks' => 20,
        ]);

        Assessment::create([
            'class_group_id' => 1,
            'name' => 'Project 1',
            'type' => 'project',
            'weightage' => 30,
            'max_marks' => 30,
        ]);

        Assessment::create([
            'class_group_id' => 1,
            'name' => 'Final Exam',
            'type' => 'exam',
            'weightage' => 25,
            'max_marks' => 25,
        ]);

        // Assessments for Digital Forensics - Class B (Class Group ID 2)
        Assessment::create([
            'class_group_id' => 2,
            'name' => 'Task 1',
            'type' => 'task',
            'weightage' => 5,
            'max_marks' => 5,
        ]);

        Assessment::create([
            'class_group_id' => 2,
            'name' => 'Quiz 1',
            'type' => 'quiz',
            'weightage' => 10,
            'max_marks' => 10,
        ]);

        Assessment::create([
            'class_group_id' => 2,
            'name' => 'Test 1',
            'type' => 'test',
            'weightage' => 20,
            'max_marks' => 20,
        ]);

        // Assessments for Back-end Technology - Class A (Class Group ID 3)
        Assessment::create([
            'class_group_id' => 3,
            'name' => 'Assignment 1',
            'type' => 'task',
            'weightage' => 15,
            'max_marks' => 15,
        ]);

        Assessment::create([
            'class_group_id' => 3,
            'name' => 'Midterm Test',
            'type' => 'test',
            'weightage' => 25,
            'max_marks' => 25,
        ]);

        Assessment::create([
            'class_group_id' => 3,
            'name' => 'Project',
            'type' => 'project',
            'weightage' => 35,
            'max_marks' => 35,
        ]);

        // Assessments for Network Design (Class Group ID 5)
        Assessment::create([
            'class_group_id' => 5,
            'name' => 'Lab Activity 1',
            'type' => 'lab',
            'weightage' => 20,
            'max_marks' => 20,
        ]);

        Assessment::create([
            'class_group_id' => 5,
            'name' => 'Lab Activity 2',
            'type' => 'lab',
            'weightage' => 20,
            'max_marks' => 20,
        ]);

        Assessment::create([
            'class_group_id' => 5,
            'name' => 'Quiz',
            'type' => 'quiz',
            'weightage' => 20,
            'max_marks' => 20,
        ]);
    }
}
