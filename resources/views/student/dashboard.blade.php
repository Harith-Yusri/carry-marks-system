@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h4 class="page-heading mb-2">Student Dashboard</h4>
            <p class="page-subtitle">Overview of your current courses, progress, and the latest marks.</p>
        </div>
        <div class="d-flex flex-wrap gap-2 mt-3 mt-md-0">
            <a href="{{ route('marks.report') }}" class="btn btn-outline-primary">Download Report</a>
            <a href="{{ route('my.mark') }}" class="btn btn-primary">Go to My Mark</a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm rounded-xl h-100" style="border-radius: 18px; border: none;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge badge-pill" style="background: rgba(59, 130, 246, .12); color: #2563eb; padding: 0.75rem 1rem; border-radius: 999px; font-weight: 600;">{{ $subjectCount }} Subjects</span>
                        <i class="fas fa-book fa-2x text-primary"></i>
                    </div>
                    <h3 class="mb-1" style="color: #1e3a8a; font-weight: 700;">Active Courses</h3>
                    <p class="mb-0 text-secondary">A quick overview of your current semester load.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm rounded-xl h-100" style="border-radius: 18px; border: none;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge badge-pill" style="background: rgba(14, 165, 233, .12); color: #0284c7; padding: 0.75rem 1rem; border-radius: 999px; font-weight: 600;">{{ $assessmentCount }} Assessments</span>
                        <i class="fas fa-clipboard-list fa-2x text-info"></i>
                    </div>
                    <h3 class="mb-1" style="color: #1e3a8a; font-weight: 700;">Assessments</h3>
                    <p class="mb-0 text-secondary">Upcoming or recently graded assessments.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm rounded-xl h-100" style="border-radius: 18px; border: none;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge badge-pill" style="background: rgba(16, 185, 129, .12); color: #059669; padding: 0.75rem 1rem; border-radius: 999px; font-weight: 600;">{{ $progress }}% Progress</span>
                        <i class="fas fa-chart-line fa-2x text-success"></i>
                    </div>
                    <h3 class="mb-1" style="color: #1e3a8a; font-weight: 700;">Semester Progress</h3>
                    <p class="mb-0 text-secondary">Your current grade progress based on assessments.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm rounded-xl">
        <div class="card-header bg-white border-bottom" style="border-radius: 18px 18px 0 0;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                <div>
                    <h5 class="mb-1" style="color: #1e3a8a; font-weight: 700;">Course Progress</h5>
                    <p class="mb-0 text-secondary">Track your current progress across each enrolled course.</p>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-clean table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 70px;">Num</th>
                            <th>Course ID</th>
                            <th>Assessment Name</th>
                            <th>Weightage</th>
                            <th>Status</th>
                            <th>Score Obtained</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentMarks as $index => $mark)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $mark->assessment->classGroup->course->code }}</td>
                            <td>{{ $mark->assessment->name }}</td>
                            <td>{{ $mark->assessment->weightage }}%</td>
                            <td>
                                @if($mark->status === 'graded')
                                <span class="badge badge-success" style="background: #d1fae5; color: #047857; border-radius: 12px;">Graded</span>
                                @else
                                <span class="badge badge-warning" style="background: #fef3c7; color: #b45309; border-radius: 12px;">Pending</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $mark->status === 'graded' ? number_format($mark->marks_obtained, 1) : '--' }} / {{ number_format($mark->assessment->max_marks, 0) }}</strong>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No recent marks available.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
