<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\ClassGroup;
use App\Models\Assessment;
use App\Models\User;
use App\Models\Mark;
use Illuminate\Support\MessageBag;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $lecturerId = auth()->id();
        $query = $request->query('query', '');

        // Fetch courses for the lecturer
        $coursesQuery = Course::where('lecturer_id', $lecturerId)
            ->with(['classGroups.students']);

        if ($query !== '') {
            $coursesQuery->where(function($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%')
                  ->orWhere('code', 'like', '%' . $query . '%');
            });
        }

        $coursesDB = $coursesQuery->get();

        $courses = $coursesDB->map(function ($course) {
            $registeredClasses = $course->classGroups->count();
            $studentsCount = $course->classGroups->sum(fn($cg) => $cg->students->count());
            $classList = $course->classGroups->pluck('class_code')->implode(', ');

            return [
                'id' => $course->id,
                'title' => $course->name,
                'code' => $course->code,
                'subtitle' => $course->description ?? 'Course Description',
                'registered_classes' => $registeredClasses,
                'class_list' => $classList ?: 'No classes',
                'students' => $studentsCount,
                'color' => '#' . substr(md5($course->code), 0, 6),
            ];
        });

        return view('lecturer.grades', [
            'courses' => $courses,
            'query' => $query,
        ]);
    }

    public function classes(Request $request, string $courseCode)
    {
        $lecturerId = auth()->id();
        
        $course = Course::where('code', $courseCode)
            ->where('lecturer_id', $lecturerId)
            ->with(['classGroups.students'])
            ->firstOrFail();

        $query = $request->query('query', '');
        
        $classGroups = $course->classGroups;

        if ($query !== '') {
            $classGroups = $classGroups->filter(function ($item) use ($query) {
                return str_contains(strtolower($item->class_code ?? $item->id), strtolower($query));
            });
        }

        $classes = $classGroups->map(function ($cg) {
            return [
                'id' => $cg->class_code ?? $cg->id,
                'real_id' => $cg->id,
                'students' => $cg->students->count(),
            ];
        });

        $courseData = [
            'title' => $course->name,
            'code' => $course->code,
        ];

        return view('lecturer.class-list', [
            'course' => $courseData,
            'classes' => array_values($classes->toArray()),
            'query' => $query,
        ]);
    }

    public function gradeClass(string $courseCode, string $classId)
    {
        $lecturerId = auth()->id();
        
        $course = Course::where('code', $courseCode)
            ->where('lecturer_id', $lecturerId)
            ->firstOrFail();

        // classId could be the actual ID or class_code
        $classGroup = ClassGroup::where('course_id', $course->id)
            ->where(function($q) use ($classId) {
                $q->where('id', $classId)->orWhere('class_code', $classId);
            })->firstOrFail();

        $assessments = Assessment::where('class_group_id', $classGroup->id)->get();
        
        // Fetch all students in this class group
        $studentsDB = $classGroup->students()->with(['marks' => function($q) use ($assessments) {
            $q->whereIn('assessment_id', $assessments->pluck('id'));
        }])->get();

        $students = $studentsDB->map(function($student) use ($assessments) {
            $studentData = [
                'db_id' => $student->id,          // real DB id for form field names
                'id'    => $student->id_number,   // student number for display
                'name'  => $student->name,
            ];
            
            // Map marks by assessment id
            $marksByAssoc = $student->marks->keyBy('assessment_id');
            foreach ($assessments as $assessment) {
                $studentData['assessment_' . $assessment->id] = $marksByAssoc->get($assessment->id)?->marks_obtained;
            }
            
            return $studentData;
        });

        $courseData = [
            'title' => $course->name,
            'code' => $course->code,
        ];
        
        $classData = [
            'id' => $classGroup->class_code ?? $classGroup->id,
            'real_id' => $classGroup->id,
        ];

        return view('lecturer.grade-entry', [
            'course' => $courseData,
            'class' => $classData,
            'students' => $students,
            'assessments' => $assessments,
        ]);
    }

    public function saveMarks(Request $request, string $courseCode, string $classId)
    {
        $lecturerId = auth()->id();

        $course = Course::where('code', $courseCode)
            ->where('lecturer_id', $lecturerId)
            ->firstOrFail();

        $classGroup = ClassGroup::where('course_id', $course->id)
            ->where(function($q) use ($classId) {
                $q->where('id', $classId)->orWhere('class_code', $classId);
            })->firstOrFail();

        $assessments = Assessment::where('class_group_id', $classGroup->id)->get();
        $studentIds = $classGroup->students()->pluck('users.id')->map(fn ($id) => (int) $id);
        $studentIdSet = $studentIds->flip();
        $assessmentById = $assessments->keyBy('id');

        // marks[student_id][assessment_id] = value
        $marksInput = $request->input('marks', []);
        $errors = new MessageBag();
        $validatedMarks = [];

        foreach ($marksInput as $studentId => $studentMarks) {
            $studentId = (int) $studentId;

            if (! $studentIdSet->has($studentId) || ! is_array($studentMarks)) {
                continue;
            }

            foreach ($studentMarks as $assessmentId => $value) {
                $assessmentId = (int) $assessmentId;
                $assessment = $assessmentById->get($assessmentId);

                if (! $assessment) {
                    continue;
                }

                if ($value !== null && $value !== '') {
                    if (! is_numeric($value)) {
                        $errors->add('marks', 'Marks must be numeric.');
                        continue;
                    }

                    if ((float) $value < 0 || (float) $value > (float) $assessment->max_marks) {
                        $errors->add('marks', "Marks for {$assessment->name} must be between 0 and {$assessment->max_marks}.");
                        continue;
                    }
                }

                $validatedMarks[] = [
                    'student_id' => $studentId,
                    'assessment_id' => $assessment->id,
                    'value' => $value,
                ];
            }
        }

        if ($errors->isNotEmpty()) {
            return redirect()
                ->route('grade.class', ['course' => $courseCode, 'classId' => $classGroup->id])
                ->withErrors($errors);
        }

        foreach ($validatedMarks as $markData) {
            $value = $markData['value'];

            Mark::updateOrCreate(
                ['assessment_id' => $markData['assessment_id'], 'student_id' => $markData['student_id']],
                [
                    'marks_obtained' => ($value !== null && $value !== '') ? $value : null,
                    'status' => ($value !== null && $value !== '') ? 'graded' : 'pending',
                ]
            );
        }

        return redirect()
            ->route('grade.class', ['course' => $courseCode, 'classId' => $classGroup->id])
            ->with('success', 'Marks saved successfully.');
    }

    public function exportReport(Request $request, string $courseCode, string $classId)
    {
        $lecturerId = auth()->id();
        
        $course = Course::where('code', $courseCode)
            ->where('lecturer_id', $lecturerId)
            ->firstOrFail();

        $classGroup = ClassGroup::where('course_id', $course->id)
            ->where(function($q) use ($classId) {
                $q->where('id', $classId)->orWhere('class_code', $classId);
            })->firstOrFail();

        $assessments = Assessment::where('class_group_id', $classGroup->id)->get();
        
        $studentsDB = $classGroup->students()->with(['marks' => function($q) use ($assessments) {
            $q->whereIn('assessment_id', $assessments->pluck('id'));
        }])->get();

        $filename = "grade_report_{$course->code}_" . ($classGroup->class_code ?? $classGroup->id) . ".csv";

        return response()->streamDownload(function () use ($studentsDB, $assessments) {
            $output = fopen('php://output', 'w');
            
            $totalMaxMarks = $assessments->sum('max_marks');
            
            // Header Row
            $headers = ['Student ID', 'Name'];
            foreach ($assessments as $assessment) {
                $headers[] = $assessment->name . ' (' . $assessment->max_marks . ')';
            }
            $headers[] = 'Total (' . $totalMaxMarks . ')';
            fputcsv($output, $headers);

            // Data Rows
            foreach ($studentsDB as $student) {
                $row = [
                    $student->id_number,
                    $student->name,
                ];
                
                $studentTotal = 0;
                $marksByAssoc = $student->marks->keyBy('assessment_id');
                foreach ($assessments as $assessment) {
                    $mark = $marksByAssoc->get($assessment->id);
                    if ($mark) {
                        $row[] = $mark->marks_obtained;
                        $studentTotal += $mark->marks_obtained;
                    } else {
                        $row[] = '';
                    }
                }
                $row[] = $studentTotal;
                
                fputcsv($output, $row);
            }
            
            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
