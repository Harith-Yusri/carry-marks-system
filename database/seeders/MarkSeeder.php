<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\Mark;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // For every assessment, create marks for all enrolled students in its class group.
        // We will make some courses fully graded and some fully pending.
        DB::table('marks')->delete();

        $assessments = Assessment::with('classGroup.course')->get();
        $studentCourseTiers = User::query()
            ->where('role', 'Student')
            ->with(['classGroups' => fn ($query) => $query->select('class_groups.id', 'course_id')->orderBy('course_id')])
            ->get()
            ->mapWithKeys(function ($student) {
                $courseIds = $student->classGroups
                    ->pluck('course_id')
                    ->unique()
                    ->values();

                return [
                    $student->id => [
                        $courseIds->get(0) => 'high',
                        $courseIds->get(1) => 'medium',
                        $courseIds->get(2) => 'low',
                    ],
                ];
            });

        foreach ($assessments as $assessment) {
            $course = $assessment->classGroup ? $assessment->classGroup->course : null;
            if (!$course) continue;

            $students = $assessment->classGroup
                ? $assessment->classGroup->students()->get()
                : collect();

            foreach ($students as $student) {
                $max = (int) $assessment->max_marks;

                // Deterministic pseudo randomness based on ids
                $seed = (int) (($assessment->id * 1000) + $student->id);
                $tier = $studentCourseTiers[$student->id][$course->id] ?? 'normal';

                // Make course_id modulo 3 determine grading status:
                // 0 => All Pending
                // 1 => All Graded
                // 2 => Mix
                $remainder = $course->id % 3;

                if (in_array($tier, ['high', 'medium', 'low'], true)) {
                    $status = 'graded';
                } elseif ($remainder === 0) {
                    $status = 'pending';
                } elseif ($remainder === 1) {
                    $status = 'graded';
                } else {
                    $status = ($seed % 100 < 25) ? 'pending' : 'graded';
                }

                $marksObtained = null;

                if ($status === 'graded') {
                    $assessmentAdjustment = (($assessment->id * 13 + $student->id) % 11) - 5;
                    $basePercent = match ($tier) {
                        'high' => 88 + (($student->id + $course->id) % 8),
                        'medium' => 67 + (($student->id + $course->id) % 10),
                        'low' => 38 + (($student->id + $course->id) % 9),
                        default => 58 + (($student->id * 7 + $course->id * 11) % 30),
                    };
                    $scorePercent = max(30, min(98, $basePercent + $assessmentAdjustment));
                    $marksObtained = round(($scorePercent / 100) * $max, 2);
                }

                Mark::updateOrCreate(
                    [
                        'assessment_id' => $assessment->id,
                        'student_id' => $student->id,
                    ],
                    [
                        'marks_obtained' => $marksObtained,
                        'status' => $status,
                    ]
                );
            }
        }
    }
}
