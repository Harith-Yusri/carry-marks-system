<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Assessment;
use App\Models\Course;
use App\Models\User;
use App\Models\ClassGroup;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if ($user->role === 'Lecturer') {
            $subjectCount = $user->courses()->count();
            $studentCount = DB::table('class_group_student')
                ->join('class_groups', 'class_group_student.class_group_id', '=', 'class_groups.id')
                ->join('courses', 'class_groups.course_id', '=', 'courses.id')
                ->where('courses.lecturer_id', $user->id)
                ->distinct()
                ->count('class_group_student.student_id');

            $assessmentCount = DB::table('assessments')
                ->join('class_groups', 'assessments.class_group_id', '=', 'class_groups.id')
                ->join('courses', 'class_groups.course_id', '=', 'courses.id')
                ->where('courses.lecturer_id', $user->id)
                ->count();
                
            // Fetch assessments for the lecturer's courses to determine Graded/Ungraded status
            $assessments = Assessment::with(['classGroup.course', 'marks'])
                ->whereHas('classGroup.course', function ($query) use ($user) {
                    $query->where('lecturer_id', $user->id);
                })->get();
                
            $gradedAssessments = collect();
            $ungradedAssessments = collect();
            
            foreach ($assessments as $assessment) {
                // If there are no marks, or if any mark is 'pending', it's ungraded.
                if ($assessment->marks->isEmpty() || $assessment->marks->where('status', 'pending')->isNotEmpty()) {
                    $ungradedAssessments->push($assessment);
                } else {
                    $gradedAssessments->push($assessment);
                }
            }

            return view('lecturer.dashboard', compact('subjectCount', 'studentCount', 'assessmentCount', 'gradedAssessments', 'ungradedAssessments'));
        }

        // Student Dashboard
        $activeCourses = $user->classGroups()->with('course')->get()->pluck('course')->unique('id');
        $subjectCount = $activeCourses->count();
        
        $assessments = Assessment::whereIn('class_group_id', $user->classGroups->pluck('id'))->get();
        $assessmentCount = $assessments->count();
        
        // Progress Calculation (e.g. Total Marks obtained / Total Max Marks for graded assessments)
        $studentMarks = $user->marks()->with('assessment.classGroup.course')->get();
        
        $totalMax = 0;
        $totalObtained = 0;
        foreach ($studentMarks as $mark) {
            if ($mark->status === 'graded') {
                $totalMax += $mark->assessment->max_marks;
                $totalObtained += $mark->marks_obtained;
            }
        }
        $progress = $totalMax > 0 ? round(($totalObtained / $totalMax) * 100) : 0;
        
        // Recent Marks to display
        $recentMarks = $studentMarks->sortByDesc('updated_at')->take(5);

        return view('student.dashboard', compact('subjectCount', 'assessmentCount', 'progress', 'recentMarks'));
    }

    public function marks(Request $request)
    {
        $user = auth()->user();
        $query = $request->query('query', '');
        $courses = collect();

        if ($user && $user->role === 'Student') {
            $courses = $user->classGroups()->with('course')->get()->pluck('course')->unique('id');

            if ($query !== '') {
                $courses = $courses->filter(function ($course) use ($query) {
                    return str_contains(strtolower($course->code), strtolower($query))
                        || str_contains(strtolower($course->name), strtolower($query));
                });
            }
        }

        return view('student.marks', compact('courses', 'query'));
    }

    public function downloadReport()
    {
        $user = auth()->user();
        abort_unless($user && $user->role === 'Student', 403);

        $marks = $user->marks()
            ->with('assessment.classGroup.course')
            ->get();

        // Calculate overall progress
        $overallTotalMax = 0;
        $overallTotalObtained = 0;
        
        $marksByCourse = [];
        
        foreach ($marks as $mark) {
            $course = $mark->assessment->classGroup->course;
            
            if (!isset($marksByCourse[$course->code])) {
                $marksByCourse[$course->code] = [
                    'course_name' => $course->name,
                    'marks' => collect(),
                    'total_max' => 0,
                    'total_obtained' => 0
                ];
            }
            
            $marksByCourse[$course->code]['marks']->push($mark);
            
            if ($mark->status === 'graded') {
                $marksByCourse[$course->code]['total_max'] += $mark->assessment->max_marks;
                $marksByCourse[$course->code]['total_obtained'] += $mark->marks_obtained;
                
                $overallTotalMax += $mark->assessment->max_marks;
                $overallTotalObtained += $mark->marks_obtained;
            }
        }
        
        $overallProgress = $overallTotalMax > 0 ? round(($overallTotalObtained / $overallTotalMax) * 100) : 0;
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('student.report-pdf', compact('user', 'marksByCourse', 'overallProgress'));
        
        return $pdf->download('carry-marks-report-' . $user->id_number . '.pdf');
    }

    public function marksBreakdown($courseCode)
    {
        $user = auth()->user();
        $course = Course::where('code', $courseCode)->firstOrFail();
        
        $classGroup = $user->classGroups()->where('course_id', $course->id)->firstOrFail();
        
        $assessments = Assessment::where('class_group_id', $classGroup->id)->get();
        
        $marks = $user->marks()->whereIn('assessment_id', $assessments->pluck('id'))->get()->keyBy('assessment_id');
        
        return view('student.marks-breakdown', compact('course', 'assessments', 'marks'));
    }
}
