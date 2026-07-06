<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentEnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = User::query()
            ->where('role', 'Student')
            ->orderBy('id')
            ->get();

        $courses = Course::query()
            ->with(['classGroups' => fn ($query) => $query->orderBy('id')])
            ->orderBy('id')
            ->get();

        if ($students->isEmpty() || $courses->isEmpty()) {
            return;
        }

        DB::table('class_group_student')->delete();

        $subjectsPerStudent = min(7, $courses->count());
        $classCounts = [];

        foreach ($courses as $course) {
            foreach ($course->classGroups as $classGroup) {
                $classCounts[$classGroup->id] = 0;
            }
        }

        foreach ($students as $studentIndex => $student) {
            for ($offset = 0; $offset < $subjectsPerStudent; $offset++) {
                $course = $courses[($studentIndex + $offset) % $courses->count()];
                $classGroups = $course->classGroups;

                if ($classGroups->isEmpty()) {
                    continue;
                }

                $classGroup = $classGroups
                    ->filter(fn ($group) => $classCounts[$group->id] < $group->capacity)
                    ->sortBy(fn ($group) => $classCounts[$group->id])
                    ->first();

                if (! $classGroup) {
                    continue;
                }

                $classGroup->students()->attach($student->id);
                $classCounts[$classGroup->id]++;
            }
        }
    }
}
