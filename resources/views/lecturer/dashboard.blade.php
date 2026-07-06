@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1" style="color: #1e3a8a; font-weight: 700;">Lecturer Dashboard</h3>
            <p class="mb-0 text-secondary">Welcome back! Here is a quick overview of your teaching activities.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 rounded">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-secondary text-uppercase">Total Students</h6>
                            <h2 class="fw-bold">{{ $studentCount }}</h2>
                        </div>
                        <div class="bg-primary text-white rounded-circle p-3">
                            <i class="fas fa-user-graduate fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 rounded">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-secondary text-uppercase">Total Subjects</h6>
                            <h2 class="fw-bold">{{ $subjectCount }}</h2>
                        </div>
                        <div class="bg-info text-white rounded-circle p-3">
                            <i class="fas fa-book fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 rounded">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-secondary text-uppercase">Total Assessment</h6>
                            <h2 class="fw-bold">{{ $assessmentCount }}</h2>
                        </div>
                        <div class="bg-warning text-white rounded-circle p-3">
                            <i class="fas fa-clipboard-list fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded mt-4">
        <div class="card-body">
            <h5 class="mb-3" style="color: #1e3a8a; font-weight: 700;">Quick Action</h5>
            <div class="d-flex flex-wrap">
                <a href="{{ route('grades') }}" class="btn btn-light border rounded-pill px-4 py-2 mr-3 mb-3">Grade Assessment</a>
                <a href="{{ route('assessment') }}" class="btn btn-light border rounded-pill px-4 py-2 mr-3 mb-3">Create Assessment</a>
                <a href="{{ route('grades') }}" class="btn btn-light border rounded-pill px-4 py-2 mb-3">List of Course</a>
            </div>
        </div>
    </div>

    <div class="row mt-1">
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 rounded">
                <div class="card-header bg-white border-bottom-0">
                    <h5 class="mb-0" style="color: #2563eb; font-weight: 700;">Ungraded Assessment</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @forelse($ungradedAssessments as $assessment)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $assessment->classGroup->course->code }} - {{ $assessment->name }} ({{ $assessment->classGroup->class_code ?? $assessment->classGroup->id }})
                            <span class="badge badge-danger badge-pill">{{ $assessment->weightage }}% Weightage</span>
                        </li>
                        @empty
                        <li class="list-group-item text-center text-muted">No ungraded assessments</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 rounded">
                <div class="card-header bg-white border-bottom-0">
                    <h5 class="mb-0" style="color: #16a34a; font-weight: 700;">Graded</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @forelse($gradedAssessments as $assessment)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $assessment->classGroup->course->code }} - {{ $assessment->name }} ({{ $assessment->classGroup->class_code ?? $assessment->classGroup->id }})
                            <span class="badge badge-success badge-pill">Done</span>
                        </li>
                        @empty
                        <li class="list-group-item text-center text-muted">No graded assessments</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection