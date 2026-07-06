<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assessment;
use App\Models\Course;
use App\Models\ClassGroup;

class AssessmentController extends Controller
{
    /**
     * Display the assessment management page with real DB data.
     */
    public function index()
    {
        $lecturerId = auth()->id();

        // Load all assessments belonging to this lecturer's class groups
        $assessments = Assessment::with(['classGroup.course'])
            ->whereHas('classGroup.course', function ($q) use ($lecturerId) {
                $q->where('lecturer_id', $lecturerId);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Load courses + their class groups for the create modal dropdowns
        $courses = Course::where('lecturer_id', $lecturerId)
            ->with('classGroups')
            ->get();

        return view('lecturer.assessment', compact('assessments', 'courses'));
    }

    /**
     * Store a newly created assessment in the DB.
     */
    public function store(Request $request)
    {
        $lecturerId = auth()->id();

        $validated = $request->validate([
            'class_group_id' => 'required|integer|exists:class_groups,id',
            'name'           => 'required|string|max:255',
            'type'           => 'required|string|in:Test,Quiz,Assignment,Project',
            'max_marks'      => 'required|numeric|min:1',
            'weightage'      => 'required|numeric|min:0|max:100',
        ]);

        // Ensure the class group belongs to this lecturer
        $classGroup = ClassGroup::whereHas('course', function ($q) use ($lecturerId) {
            $q->where('lecturer_id', $lecturerId);
        })->findOrFail($validated['class_group_id']);

        Assessment::create([
            'class_group_id' => $classGroup->id,
            'name'           => $validated['name'],
            'type'           => $validated['type'],
            'max_marks'      => $validated['max_marks'],
            'weightage'      => $validated['weightage'],
        ]);

        return redirect()->route('assessment')->with('success', 'Assessment created successfully.');
    }

    /**
     * Update the specified assessment.
     */
    public function update(Request $request)
    {
        $lecturerId = auth()->id();

        $validated = $request->validate([
            'assessment_id' => 'required|integer|exists:assessments,id',
            'name'          => 'required|string|max:255',
            'type'          => 'required|string|in:Test,Quiz,Assignment,Project',
            'max_marks'     => 'required|numeric|min:1',
            'weightage'     => 'required|numeric|min:0|max:100',
        ]);

        $assessment = Assessment::whereHas('classGroup.course', function ($q) use ($lecturerId) {
            $q->where('lecturer_id', $lecturerId);
        })->findOrFail($validated['assessment_id']);

        $assessment->update([
            'name'      => $validated['name'],
            'type'      => $validated['type'],
            'max_marks' => $validated['max_marks'],
            'weightage' => $validated['weightage'],
        ]);

        return redirect()->route('assessment')->with('success', 'Assessment updated successfully.');
    }

    /**
     * Delete the specified assessment.
     */
    public function destroy(Request $request)
    {
        $lecturerId = auth()->id();

        $assessment = Assessment::whereHas('classGroup.course', function ($q) use ($lecturerId) {
            $q->where('lecturer_id', $lecturerId);
        })->findOrFail($request->input('assessment_id'));

        $assessment->delete();

        return redirect()->route('assessment')->with('success', 'Assessment deleted successfully.');
    }
}
