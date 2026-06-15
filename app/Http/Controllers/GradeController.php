<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GradeController extends Controller
{
    private function courseData(): array
    {
        return [
            [
                'title' => 'Digital Forensics',
                'code' => 'ITT593',
                'subtitle' => 'Cybercrime Investigation',
                'registered_classes' => 3,
                'class_list' => 'RCDCS2515A, B, C',
                'students' => 75,
                'color' => '#3b82f6',
                'classes' => [
                    ['id' => 'RCDCS2515A', 'students' => 75],
                    ['id' => 'RCDCS2515B', 'students' => 72],
                    ['id' => 'RCDCS2515C', 'students' => 78],
                ],
            ],
            [
                'title' => 'Back-end Technology',
                'code' => 'ITT626',
                'subtitle' => 'Server-side and Databases',
                'registered_classes' => 2,
                'class_list' => 'RCDCS2515B, C',
                'students' => 50,
                'color' => '#0ea5e9',
                'classes' => [
                    ['id' => 'RCDCS2515B', 'students' => 50],
                    ['id' => 'RCDCS2515C', 'students' => 48],
                ],
            ],
            [
                'title' => 'Network Design and Management',
                'code' => 'ITT550',
                'subtitle' => 'Complex Network Principles',
                'registered_classes' => 1,
                'class_list' => 'RCDCS2515A',
                'students' => 30,
                'color' => '#14b8a6',
                'classes' => [
                    ['id' => 'RCDCS2515A', 'students' => 30],
                ],
            ],
        ];
    }

    public function index(Request $request)
    {
        $courses = $this->courseData();
        $query = $request->query('query', '');

        if ($query !== '') {
            $courses = array_filter($courses, function ($course) use ($query) {
                return str_contains(strtolower($course['title']), strtolower($query))
                    || str_contains(strtolower($course['code']), strtolower($query));
            });
        }

        return view('lecturer.grades', [
            'courses' => array_values($courses),
            'query' => $query,
        ]);
    }

    public function classes(Request $request, string $course)
    {
        $courseData = collect($this->courseData())->firstWhere('code', $course);

        if (! $courseData) {
            abort(404);
        }

        $query = $request->query('query', '');
        $classes = $courseData['classes'];

        if ($query !== '') {
            $classes = array_filter($classes, function ($item) use ($query) {
                return str_contains(strtolower($item['id']), strtolower($query));
            });
        }

        return view('lecturer.class-list', [
            'course' => $courseData,
            'classes' => array_values($classes),
            'query' => $query,
        ]);
    }

    public function gradeClass(string $course, string $classId)
    {
        $courseData = collect($this->courseData())->firstWhere('code', $course);

        if (! $courseData) {
            abort(404);
        }

        $class = collect($courseData['classes'])->firstWhere('id', $classId);

        if (! $class) {
            abort(404);
        }

        $students = [
            ['id' => '2025136501', 'name' => 'Ahmad Ali', 'quiz' => 5, 'midterm1' => 19, 'midterm2' => 19],
            ['id' => '2025137801', 'name' => 'Sarah Ahmad', 'quiz' => 3, 'midterm1' => 15, 'midterm2' => 17],
            ['id' => '2025187432', 'name' => 'Ahrah Nad', 'quiz' => 6, 'midterm1' => null, 'midterm2' => 20],
        ];

        return view('lecturer.grade-entry', [
            'course' => $courseData,
            'class' => $class,
            'students' => $students,
        ]);
    }

    public function assessment()
    {
        return view('lecturer.assessment');
    }
}
