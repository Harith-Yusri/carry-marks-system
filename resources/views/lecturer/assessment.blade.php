@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h3 class="mb-1" style="color: #1e3a8a; font-weight: 700;">Assessments</h3>
            <p class="mb-0 text-secondary">Create and manage assessments for your courses.</p>
        </div>
        <button type="button" class="btn btn-primary mt-3 mt-md-0" data-toggle="modal" data-target="#createAssessmentModal" style="border-radius: 50px; padding: 8px 24px; font-weight: 600;">
            <i class="fas fa-plus mr-2"></i>Create New Assessment
        </button>
    </div>

    <!-- Search Bar -->
    <div class="mb-4">
        <input type="search" id="searchAssessments" class="form-control" placeholder="🔍 Search assessments..." style="border-radius: 50px; padding: 12px 20px; border: 2px solid #e5e7eb; font-size: 15px;">
    </div>

    <!-- Assessment Table -->
    <div class="card shadow-sm border-0 rounded">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-clean mb-0">
                    <thead>
                        <tr>
                            <th style="width: 50px;">Num</th>
                            <th>Course ID</th>
                            <th>Class ID</th>
                            <th>Task Name</th>
                            <th style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>ITT593</td>
                            <td>RCDCS2515B</td>
                            <td>Test 1</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-link text-danger" data-toggle="tooltip" title="Delete" onclick="confirmDelete(1)">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-link text-success" data-toggle="modal" data-target="#editAssessmentModal" onclick="editAssessment(1)" data-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>ITT626</td>
                            <td>RCDCS2515A</td>
                            <td>Test 1</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-link text-danger" data-toggle="tooltip" title="Delete" onclick="confirmDelete(2)">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-link text-success" data-toggle="modal" data-target="#editAssessmentModal" onclick="editAssessment(2)" data-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>ITT550</td>
                            <td>RCDCS2555A</td>
                            <td>Task 1</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-link text-danger" data-toggle="tooltip" title="Delete" onclick="confirmDelete(3)">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-link text-success" data-toggle="modal" data-target="#editAssessmentModal" onclick="editAssessment(3)" data-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Sticky Footer Actions -->
    <div class="sticky-actions d-flex flex-column flex-md-row justify-content-between align-items-center mt-4">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-block btn-md-auto">Back to Dashboard</a>
    </div>
</div>

<!-- Create Assessment Modal -->
<div class="modal fade" id="createAssessmentModal" tabindex="-1" role="dialog" aria-labelledby="createAssessmentLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content border-0 rounded">
            <div class="modal-header border-bottom" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <h5 class="modal-title" id="createAssessmentLabel" style="font-weight: 700;">CREATE NEW ASSESSMENT</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('assessments.store') }}">
                @csrf
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label" style="font-weight: 600; color: #374151;">Choose Course</label>
                            <select class="form-control form-control-lg" name="course_id" required style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                                <option value="">Select Course ID</option>
                                <option value="ITT626">ITT626</option>
                                <option value="ITT593">ITT593</option>
                                <option value="ITT550">ITT550</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label" style="font-weight: 600; color: #374151;">Choose Class</label>
                            <select class="form-control form-control-lg" name="class_id" required style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                                <option value="">Select Class ID</option>
                                <option value="ITT593 - RCDCS355">ITT593 - RCDCS355</option>
                                <option value="ITT550 - RCDCS3A">ITT550 - RCDCS3A</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" style="font-weight: 600; color: #374151;">Task Name</label>
                        <input type="text" class="form-control form-control-lg" name="task_name" placeholder="e.g., Final Project" required style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label" style="font-weight: 600; color: #374151;">Max Marks</label>
                            <input type="number" class="form-control form-control-lg" name="max_marks" placeholder="50" required style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label" style="font-weight: 600; color: #374151;">Weightage (%)</label>
                            <input type="number" class="form-control form-control-lg" name="weightage" placeholder="e.g., 20" required style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" style="font-weight: 600; color: #374151;">Deadline</label>
                        <input type="date" class="form-control form-control-lg" name="deadline" value="2026-06-12" required style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                    </div>
                </div>
                <div class="modal-footer border-top bg-light" style="padding: 20px;">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 50px; padding: 8px 24px;">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="border-radius: 50px; padding: 8px 24px; font-weight: 600;">Create Assessment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Assessment Modal -->
<div class="modal fade" id="editAssessmentModal" tabindex="-1" role="dialog" aria-labelledby="editAssessmentLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content border-0 rounded">
            <div class="modal-header border-bottom" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <h5 class="modal-title" id="editAssessmentLabel" style="font-weight: 700;">Update Assessment Details</h5>
                <small class="text-light" id="assessmentTitle" style="display: block; margin-top: 5px;">Test 1 - ITT626 (RCDCS2515A)</small>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('assessments.update') }}">
                @csrf
                <input type="hidden" name="assessment_id" id="assessment_id" value="">
                <div class="modal-body p-4">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight: 600; color: #374151;">Course ID</label>
                            <div class="p-3 bg-light rounded" style="border: 1px solid #e5e7eb;">
                                <span id="display_course_id" style="font-weight: 500;">ITT626</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight: 600; color: #374151;">Class ID</label>
                            <div class="p-3 bg-light rounded" style="border: 1px solid #e5e7eb;">
                                <span id="display_class_id" style="font-weight: 500;">RCDCS2515A</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" style="font-weight: 600; color: #374151;">Task Name</label>
                        <input type="text" class="form-control form-control-lg" id="edit_task_name" name="task_name" value="Test 1" style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label" style="font-weight: 600; color: #374151;">Assessment Type</label>
                            <select class="form-control form-control-lg" name="type" style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                                <option value="Test">Test</option>
                                <option value="Quiz">Quiz</option>
                                <option value="Assignment">Assignment</option>
                                <option value="Project">Project</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label" style="font-weight: 600; color: #374151;">Max Marks</label>
                            <input type="number" class="form-control form-control-lg" id="edit_max_marks" name="max_marks" value="50" style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight: 600; color: #374151;">Weightage %</label>
                            <input type="number" class="form-control form-control-lg" id="edit_weightage" name="weightage" value="20" style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight: 600; color: #374151;">Deadline</label>
                            <input type="date" class="form-control form-control-lg" id="edit_deadline" name="deadline" value="2026-06-12" style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" style="font-weight: 600; color: #374151;">Description (optional)</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="4" placeholder="Final Test for ITT626." style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px; resize: none;"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light" style="padding: 20px;">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 50px; padding: 8px 24px;">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="border-radius: 50px; padding: 8px 24px; font-weight: 600;">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" role="dialog" aria-labelledby="deleteConfirmLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content border-0 rounded">
            <div class="modal-header border-bottom" style="background: #fff3cd; border-bottom: 2px solid #ffc107;">
                <h5 class="modal-title" id="deleteConfirmLabel" style="font-weight: 700; color: #856404;">Confirm Deletion</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <p class="mb-0" style="font-size: 15px; color: #555;">Are you sure you want to delete this assessment? This action cannot be undone.</p>
            </div>
            <form id="deleteForm" method="POST" action="{{ route('assessments.destroy') }}" style="display: inline;">
                @csrf
                <input type="hidden" name="assessment_id" id="delete_assessment_id" value="">
                <div class="modal-footer border-top bg-light" style="padding: 15px;">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editAssessment(id) {
    // In a real app, fetch the assessment data from the server
    document.getElementById('assessment_id').value = id;
    // You can populate form fields here with actual data
}

function confirmDelete(id) {
    document.getElementById('delete_assessment_id').value = id;
    $('#deleteConfirmModal').modal('show');
}

// Search functionality
document.getElementById('searchAssessments').addEventListener('keyup', function(e) {
    const query = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('table tbody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(query) ? '' : 'none';
    });
});

// Initialize tooltips
$(function() {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@endsection