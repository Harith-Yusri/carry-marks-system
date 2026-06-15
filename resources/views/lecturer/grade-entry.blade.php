@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h3 class="mb-1" style="color: #1e3a8a; font-weight: 700;">Grading: {{ $course['title'] }} ({{ $class['id'] }})</h3>
            <p class="mb-0 text-secondary">Enter scores for your class and review the summary metrics below.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('grade.classes', ['course' => $course['code']]) }}" class="btn btn-outline-secondary">Back to Classes</a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 rounded">
                <div class="card-body text-center">
                    <div class="text-primary mb-2"><i class="fas fa-chart-line fa-2x"></i></div>
                    <h6 class="text-secondary text-uppercase">Class Average</h6>
                    <h3 class="fw-bold">39.7<span class="text-muted" style="font-size: 0.75rem;"> / 45</span></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 rounded">
                <div class="card-body text-center">
                    <div class="text-info mb-2"><i class="fas fa-chart-bar fa-2x"></i></div>
                    <h6 class="text-secondary text-uppercase">Median Score</h6>
                    <h3 class="fw-bold">41.0<span class="text-muted" style="font-size: 0.75rem;"> / 45</span></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 rounded">
                <div class="card-body text-center">
                    <div class="text-success mb-2"><i class="fas fa-medal fa-2x"></i></div>
                    <h6 class="text-secondary text-uppercase">Highest Score</h6>
                    <h3 class="fw-bold">43.0</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-clean mb-0">
                    <thead>
                        <tr>
                            <th style="width: 60px;">S/N</th>
                            <th>Student ID</th>
                            <th>Student Name</th>
                            <th style="width: 120px;">Quiz 1<br><small class="text-muted">5%</small></th>
                            <th style="width: 120px;">Midterm 1<br><small class="text-muted">20%</small></th>
                            <th style="width: 120px;">Midterm 2<br><small class="text-muted">20%</small></th>
                            <th style="width: 120px;">Total<br><small class="text-muted">45%</small></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $index => $student)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $student['id'] }}</td>
                                <td>{{ $student['name'] }}</td>
                                <td>
                                    <input type="number" class="form-control form-control-sm" min="0" max="5" value="{{ $student['quiz'] }}">
                                </td>
                                <td>
                                    <input type="number" class="form-control form-control-sm" min="0" max="20" value="{{ $student['midterm1'] ?? '' }}">
                                </td>
                                <td>
                                    <input type="number" class="form-control form-control-sm" min="0" max="20" value="{{ $student['midterm2'] }}">
                                </td>
                                <td class="align-middle">
                                    <span class="badge badge-pill badge-primary">{{ ($student['quiz'] ?? 0) + ($student['midterm1'] ?? 0) + ($student['midterm2'] ?? 0) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="sticky-actions d-flex flex-column flex-md-row justify-content-between align-items-center mt-4">
        <a href="{{ route('grade.classes', ['course' => $course['code']]) }}" class="btn btn-secondary btn-block btn-md-auto mb-3 mb-md-0">Back</a>
        <div class="d-flex flex-column flex-sm-row align-items-center w-100 w-sm-auto justify-content-sm-end">
            <button class="btn btn-outline-primary mb-2 mb-sm-0">Edit</button>
            <button class="btn btn-primary">Save</button>
        </div>
    </div>
</div>
@endsection