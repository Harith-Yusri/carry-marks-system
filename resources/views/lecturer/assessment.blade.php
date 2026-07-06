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

    {{-- Success / Error Alerts --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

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
                            <th>Course</th>
                            <th>Class</th>
                            <th>Task Name</th>
                            <th>Type</th>
                            <th>Max Marks</th>
                            <th>Weightage</th>
                            <th style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($assessments as $index => $assessment)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $assessment->classGroup->course->code ?? '—' }}</td>
                                <td>{{ $assessment->classGroup->class_code ?? '—' }}</td>
                                <td>{{ $assessment->name }}</td>
                                <td><span class="badge badge-info">{{ $assessment->type }}</span></td>
                                <td>{{ $assessment->max_marks }}</td>
                                <td>{{ $assessment->weightage }}%</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-link text-success"
                                        onclick="editAssessment({{ $assessment->id }}, '{{ addslashes($assessment->name) }}', '{{ $assessment->type }}', {{ $assessment->max_marks }}, {{ $assessment->weightage }}, '{{ $assessment->classGroup->course->code ?? '' }}', '{{ $assessment->classGroup->class_code ?? '' }}')"
                                        title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-link text-danger"
                                        onclick="confirmDelete({{ $assessment->id }})"
                                        title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">No assessments found. Create one above.</td>
                            </tr>
                        @endforelse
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
                            <select class="form-control form-control-lg" id="create_course_select" required style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                                <option value="">Select Course</option>
                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->code }} — {{ $course->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label" style="font-weight: 600; color: #374151;">Choose Class</label>
                            <select class="form-control form-control-lg" name="class_group_id" id="create_class_select" required style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                                <option value="">Select a course first</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" style="font-weight: 600; color: #374151;">Task Name</label>
                        <input type="text" class="form-control form-control-lg" name="name" placeholder="e.g., Test 1" required style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <label class="form-label" style="font-weight: 600; color: #374151;">Type</label>
                            <select class="form-control form-control-lg" name="type" required style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                                <option value="Test">Test</option>
                                <option value="Quiz">Quiz</option>
                                <option value="Assignment">Assignment</option>
                                <option value="Project">Project</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="form-label" style="font-weight: 600; color: #374151;">Max Marks</label>
                            <input type="number" class="form-control form-control-lg" name="max_marks" placeholder="50" min="1" required style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="form-label" style="font-weight: 600; color: #374151;">Weightage (%)</label>
                            <input type="number" class="form-control form-control-lg" name="weightage" placeholder="20" min="0" max="100" required style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                        </div>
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
                <small class="text-light" id="editAssessmentSubtitle" style="display: block; margin-top: 5px;"></small>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('assessments.update') }}">
                @csrf
                <input type="hidden" name="assessment_id" id="edit_assessment_id">
                <div class="modal-body p-4">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight: 600; color: #374151;">Course ID</label>
                            <div class="p-3 bg-light rounded" style="border: 1px solid #e5e7eb;">
                                <span id="display_course_id" style="font-weight: 500;">—</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-weight: 600; color: #374151;">Class ID</label>
                            <div class="p-3 bg-light rounded" style="border: 1px solid #e5e7eb;">
                                <span id="display_class_id" style="font-weight: 500;">—</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" style="font-weight: 600; color: #374151;">Task Name</label>
                        <input type="text" class="form-control form-control-lg" id="edit_name" name="name" required style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <label class="form-label" style="font-weight: 600; color: #374151;">Assessment Type</label>
                            <select class="form-control form-control-lg" name="type" id="edit_type" style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                                <option value="Test">Test</option>
                                <option value="Quiz">Quiz</option>
                                <option value="Assignment">Assignment</option>
                                <option value="Project">Project</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="form-label" style="font-weight: 600; color: #374151;">Max Marks</label>
                            <input type="number" class="form-control form-control-lg" id="edit_max_marks" name="max_marks" min="1" required style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="form-label" style="font-weight: 600; color: #374151;">Weightage %</label>
                            <input type="number" class="form-control form-control-lg" id="edit_weightage" name="weightage" min="0" max="100" required style="border-radius: 12px; border: 2px solid #e5e7eb; padding: 12px 16px;">
                        </div>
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
            <form id="deleteForm" method="POST" action="{{ route('assessments.destroy') }}">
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
// Map of course_id -> array of {id, class_code} for dynamic class dropdown
var courseClassMap = {
    @foreach ($courses as $course)
        {{ $course->id }}: [
            @foreach ($course->classGroups as $cg)
                { id: {{ $cg->id }}, code: '{{ addslashes($cg->class_code) }}' },
            @endforeach
        ],
    @endforeach
};

// Populate class dropdown when course changes in create modal
document.getElementById('create_course_select').addEventListener('change', function () {
    var courseId = this.value;
    var classSelect = document.getElementById('create_class_select');
    classSelect.innerHTML = '<option value="">Select Class</option>';
    if (courseId && courseClassMap[courseId]) {
        courseClassMap[courseId].forEach(function (cg) {
            var opt = document.createElement('option');
            opt.value = cg.id;
            opt.textContent = cg.code;
            classSelect.appendChild(opt);
        });
    }
});

// Populate edit modal fields
function editAssessment(id, name, type, maxMarks, weightage, courseCode, classCode) {
    document.getElementById('edit_assessment_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_max_marks').value = maxMarks;
    document.getElementById('edit_weightage').value = weightage;
    document.getElementById('display_course_id').textContent = courseCode;
    document.getElementById('display_class_id').textContent = classCode;
    document.getElementById('editAssessmentSubtitle').textContent = name + ' — ' + courseCode + ' (' + classCode + ')';

    // Set the correct type option
    var typeSelect = document.getElementById('edit_type');
    for (var i = 0; i < typeSelect.options.length; i++) {
        typeSelect.options[i].selected = (typeSelect.options[i].value === type);
    }

    $('#editAssessmentModal').modal('show');
}

// Populate delete modal
function confirmDelete(id) {
    document.getElementById('delete_assessment_id').value = id;
    $('#deleteConfirmModal').modal('show');
}

// Search functionality
document.getElementById('searchAssessments').addEventListener('keyup', function (e) {
    var query = e.target.value.toLowerCase();
    var rows = document.querySelectorAll('table tbody tr');
    rows.forEach(function (row) {
        row.style.display = row.textContent.toLowerCase().includes(query) ? '' : 'none';
    });
});

// Re-open create modal with errors if validation failed
@if ($errors->any() && old('name'))
    $(function() { $('#createAssessmentModal').modal('show'); });
@endif
</script>
@endsection