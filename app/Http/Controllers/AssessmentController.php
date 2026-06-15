<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AssessmentController extends Controller
{
    /**
     * Display the assessment management page
     */
    public function index()
    {
        // Mock data for assessments
        $assessments = [
            [
                'id' => 1,
                'course_id' => 'ITT593',
                'class_id' => 'RCDCS2515B',
                'task_name' => 'Test 1',
                'type' => 'Test',
                'max_marks' => 50,
                'weightage' => 20,
                'deadline' => '2026-06-12',
                'status' => 'Required'
            ],
            [
                'id' => 2,
                'course_id' => 'ITT626',
                'class_id' => 'RCDCS2515A',
                'task_name' => 'Test 1',
                'type' => 'Test',
                'max_marks' => 50,
                'weightage' => 20,
                'deadline' => '2026-06-12',
                'status' => 'Required'
            ],
            [
                'id' => 3,
                'course_id' => 'ITT550',
                'class_id' => 'RCDCS2555A',
                'task_name' => 'Task 1',
                'type' => 'Assignment',
                'max_marks' => 100,
                'weightage' => 15,
                'deadline' => '2026-06-20',
                'status' => 'Optional'
            ]
        ];

        return view('lecturer.assessment', ['assessments' => $assessments]);
    }

    /**
     * Store a newly created assessment
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|string',
            'class_id' => 'required|string',
            'task_name' => 'required|string|max:255',
            'max_marks' => 'required|numeric|min:1',
            'weightage' => 'required|numeric|min:0|max:100',
            'deadline' => 'required|date',
        ]);

        // In a real app, save to database
        // Assessment::create($validated);

        return redirect()->route('assessment')->with('success', 'Assessment created successfully');
    }

    /**
     * Update the specified assessment
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'assessment_id' => 'required|integer',
            'task_name' => 'required|string|max:255',
            'type' => 'required|string',
            'max_marks' => 'required|numeric|min:1',
            'weightage' => 'required|numeric|min:0|max:100',
            'deadline' => 'required|date',
            'description' => 'nullable|string',
        ]);

        // In a real app, update in database
        // $assessment = Assessment::findOrFail($validated['assessment_id']);
        // $assessment->update($validated);

        return redirect()->route('assessment')->with('success', 'Assessment updated successfully');
    }

    /**
     * Delete the specified assessment
     */
    public function destroy(Request $request)
    {
        $assessmentId = $request->input('assessment_id');

        // In a real app, delete from database
        // Assessment::findOrFail($assessmentId)->delete();

        return redirect()->route('assessment')->with('success', 'Assessment deleted successfully');
    }
}
