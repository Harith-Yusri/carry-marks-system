<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\ClassGroup;
use Illuminate\Database\Seeder;

class AssessmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classGroups = ClassGroup::all();

        foreach ($classGroups as $classGroup) {
            Assessment::updateOrCreate([
                'class_group_id' => $classGroup->id,
                'name' => 'Task 1',
            ], [
                'type' => 'task',
                'weightage' => 10,
                'max_marks' => 10,
            ]);

            Assessment::updateOrCreate([
                'class_group_id' => $classGroup->id,
                'name' => 'Quiz 1',
            ], [
                'type' => 'quiz',
                'weightage' => 20,
                'max_marks' => 20,
            ]);

            Assessment::updateOrCreate([
                'class_group_id' => $classGroup->id,
                'name' => 'Midterm Test',
            ], [
                'type' => 'test',
                'weightage' => 30,
                'max_marks' => 30,
            ]);

            Assessment::updateOrCreate([
                'class_group_id' => $classGroup->id,
                'name' => 'Final Project',
            ], [
                'type' => 'project',
                'weightage' => 40,
                'max_marks' => 40,
            ]);
        }
    }
}
