<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $role = auth()->user()->role;

        if ($role === 'Lecturer') {
            $subjectCount = auth()->user()->courses()->count();
            $studentCount = DB::table('class_group_student')
                ->join('class_groups', 'class_group_student.class_group_id', '=', 'class_groups.id')
                ->join('courses', 'class_groups.course_id', '=', 'courses.id')
                ->where('courses.lecturer_id', auth()->id())
                ->distinct()
                ->count('class_group_student.student_id');

            $assessmentCount = DB::table('assessments')
                ->join('class_groups', 'assessments.class_group_id', '=', 'class_groups.id')
                ->join('courses', 'class_groups.course_id', '=', 'courses.id')
                ->where('courses.lecturer_id', auth()->id())
                ->count();

            return view('lecturer.dashboard', compact('subjectCount', 'studentCount', 'assessmentCount'));
        }

        return view('student.dashboard');
    }

    public function marks()
    {
        return view('student.marks');
    }

    public function marksBreakdown($courseId)
    {
        // Mock course data
        $courses = [
            'ITT593' => ['code' => 'ITT593', 'name' => 'Digital Forensics'],
            'ITT626' => ['code' => 'ITT626', 'name' => 'Back-end Technology'],
            'ITT550' => ['code' => 'ITT550', 'name' => 'Network Design and Management'],
        ];

        $course = $courses[$courseId] ?? abort(404);

        return view('student.marks-breakdown', compact('course'));
    }
}