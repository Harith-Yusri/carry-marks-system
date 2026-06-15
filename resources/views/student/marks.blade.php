@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h4 class="page-heading mb-2">My Mark</h4>
            <p class="page-subtitle">View your subjects and access the marks breakdown for each course.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Back to Dashboard</a>
    </div>

    <div class="card shadow-sm rounded-xl mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div>
                    <h5 class="mb-1" style="color: #1e3a8a; font-weight: 700;">Choose Course</h5>
                    <p class="mb-0 text-secondary">Select a course to review the mark details and assessment summary.</p>
                </div>
                <form class="mt-2 mt-md-0" method="GET" action="#">
                    <div class="input-group" style="width: 100%; min-width: 340px;">
                        <input type="search" class="form-control" placeholder="Search course..." aria-label="Search course" style="border-radius: 999px 0 0 999px; border: 1px solid #dbeafe; padding: 10px 18px; background: #ffffff;">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit" style="border-radius: 0 999px 999px 0; padding: 5px 22px; font-weight: 600;">Search</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card shadow-sm rounded-xl">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-clean table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 70px;">Num</th>
                            <th>Course ID</th>
                            <th>Course Name</th>
                            <th style="width: 160px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>ITT593</td>
                            <td>Digital Forensics</td>
                            <td>
                                <a href="{{ route('marks.breakdown', 'ITT593') }}" class="btn btn-primary" style="border-radius: 999px; padding: 8px 24px; font-size: 14px;">See</a>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>ITT626</td>
                            <td>Back-end Technology</td>
                            <td>
                                <a href="{{ route('marks.breakdown', 'ITT626') }}" class="btn btn-primary" style="border-radius: 999px; padding: 8px 24px; font-size: 14px;">See</a>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>ITT550</td>
                            <td>Network Design and Management</td>
                            <td>
                                <a href="{{ route('marks.breakdown', 'ITT550') }}" class="btn btn-primary" style="border-radius: 999px; padding: 8px 24px; font-size: 14px;">See</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection