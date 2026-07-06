@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h3 class="mb-1" style="color: #1e3a8a; font-weight: 700;">Choose Class</h3>
            <p class="mb-0 text-secondary">Classes for {{ $course['title'] }} ({{ $course['code'] }}).</p>
        </div>
        <div class="w-100 w-md-auto mt-3 mt-md-0">
            <form class="d-flex" method="GET" action="{{ route('grade.classes', ['course' => $course['code']]) }}">
                <label class="mr-3 align-self-center" style="font-weight: 600; color: #1e3a8a;">Search:</label>
                <input type="search" name="query" class="form-control" placeholder="Search class..." value="{{ $query }}" style="min-width: 250px;">
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-clean mb-0">
                    <thead>
                        <tr>
                            <th style="width: 70px;">Num</th>
                            <th>Class ID</th>
                            <th style="width: 180px;">Students</th>
                            <th style="width: 160px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($classes as $index => $class)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $class['id'] }}</td>
                                <td><i class="fas fa-user-graduate text-primary"></i> {{ $class['students'] }} Students</td>
                                <td>
                                    <a href="{{ route('grade.class', ['course' => $course['code'], 'classId' => $class['real_id']]) }}" class="btn btn-sm btn-primary">Grade</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">No classes found for this course.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="sticky-actions d-flex flex-column flex-md-row justify-content-between align-items-center mt-4">
        <a href="{{ route('grades') }}" class="btn btn-secondary btn-block btn-md-auto mb-3 mb-md-0">Back</a>
    </div>
</div>
@endsection