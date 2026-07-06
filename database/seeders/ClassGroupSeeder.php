<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\ClassGroup;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClassGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = Course::all();

        $sections = ['A', 'B', 'C'];

        foreach ($courses as $course) {
            $classCodes = collect($sections)
                ->map(fn ($section) => $course->code . '-' . $section)
                ->all();

            $extraClassGroupIds = ClassGroup::query()
                ->where('course_id', $course->id)
                ->whereNotIn('class_code', $classCodes)
                ->pluck('id');

            if ($extraClassGroupIds->isNotEmpty()) {
                $extraAssessmentIds = DB::table('assessments')
                    ->whereIn('class_group_id', $extraClassGroupIds)
                    ->pluck('id');

                DB::table('marks')->whereIn('assessment_id', $extraAssessmentIds)->delete();
                DB::table('class_group_student')->whereIn('class_group_id', $extraClassGroupIds)->delete();
                DB::table('assessments')->whereIn('id', $extraAssessmentIds)->delete();
                ClassGroup::query()->whereIn('id', $extraClassGroupIds)->delete();
            }

            foreach ($sections as $section) {
                ClassGroup::updateOrCreate([
                    'course_id' => $course->id,
                    'class_code' => $course->code . '-' . $section,
                ], [
                    'capacity' => 30,
                ]);
            }
        }
    }
}
