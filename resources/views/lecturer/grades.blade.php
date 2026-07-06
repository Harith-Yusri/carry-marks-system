@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h3 class="mb-1" style="color: #1e3a8a; font-weight: 700;">Grade Management</h3>
            <p class="mb-0 text-secondary">Select a course and start grading students for the subjects you teach.</p>
        </div>
        <div class="w-100 w-md-auto mt-3 mt-md-0">
            <form class="d-flex" method="GET" action="{{ route('grades') }}">
                <label class="mr-3 align-self-center" style="font-weight: 600; color: #1e3a8a;">Search:</label>
                <input type="search" name="query" class="form-control" placeholder="Search course..." value="{{ $query }}" style="min-width: 250px;">
            </form>
        </div>
    </div>

    <div class="row">
        @forelse ($courses as $course)
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm border-0 rounded">
                    <div class="card-header p-4" style="background: {{ $course['color'] }}; color: white;">
                        <h5 class="mb-2">{{ $course['title'] }}</h5>
                        <span>{{ $course['code'] }}</span>
                    </div>
                    <div class="card-body">
                        <p class="text-secondary mb-2">{{ $course['subtitle'] }}</p>
                        <div class="mb-3">
                            <span class="badge badge-light d-inline-block mb-2">Registered Classes: {{ $course['registered_classes'] }}</span>
                            <div>{{ $course['class_list'] }}</div>
                        </div>
                        <div class="mb-4">
                            <span class="badge badge-light">Total Students: {{ $course['students'] }}</span>
                        </div>
                        <a href="{{ route('grade.classes', ['course' => $course['code']]) }}" class="btn btn-primary btn-block">View Classes</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">No courses match your search. Please try another keyword.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-3">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
@endsection
