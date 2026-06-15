@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h4 class="page-heading mb-2">Marks Breakdown</h4>
            <p class="page-subtitle">{{ $course['code'] }} - {{ $course['name'] }}</p>
        </div>
        <a href="{{ route('my.mark') }}" class="btn btn-outline-secondary mt-3 mt-md-0">Back</a>
    </div>

    <div class="card shadow-sm rounded-xl">
        <div class="card-header bg-white border-bottom" style="border-radius: 18px 18px 0 0;">
            <div>
                <h5 class="mb-1" style="color: #1e3a8a; font-weight: 700;">Assessment Details</h5>
                <p class="mb-0 text-secondary">Your detailed assessment breakdown and current marks for this course.</p>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-clean table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 70px;">Num</th>
                            <th>Assessment</th>
                            <th>Weightage</th>
                            <th>Mark</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Task 1</td>
                            <td>5%</td>
                            <td><strong>5 / 5</strong></td>
                            <td><span class="badge badge-success" style="background: #d1fae5; color: #047857; border-radius: 12px;">Graded</span></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Test 1</td>
                            <td>20%</td>
                            <td><strong>19 / 20</strong></td>
                            <td><span class="badge badge-success" style="background: #d1fae5; color: #047857; border-radius: 12px;">Graded</span></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Test 2</td>
                            <td>20%</td>
                            <td><strong>19 / 20</strong></td>
                            <td><span class="badge badge-success" style="background: #d1fae5; color: #047857; border-radius: 12px;">Graded</span></td>
                        </tr>
                        <tr style="background: linear-gradient(135deg, rgba(16, 185, 129, .08) 0%, rgba(5, 150, 105, .08) 100%);">
                            <td colspan="2" class="pl-4"><strong style="color: #047857; font-size: 1.05rem;">Total Carry Mark</strong></td>
                            <td><strong style="color: #047857; font-size: 1.05rem;">45%</strong></td>
                            <td colspan="2" class="text-right pr-4"><strong style="color: #047857; font-size: 1.1rem;">43 / 45 🎉</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm rounded-xl" style="border-radius: 18px; border: none;">
                <div class="card-body p-4">
                    <h5 class="mb-3" style="color: #1e3a8a; font-weight: 700;">Performance Summary</h5>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2 text-secondary">
                            <span>Course Code</span>
                            <strong>{{ $course['code'] }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2 text-secondary">
                            <span>Class</span>
                            <strong>RCDCS2515A</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2 text-secondary">
                            <span>Current Total</span>
                            <strong style="color: #059669; font-weight: 700;">43 / 45</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-0 text-secondary">
                            <span>Percentage</span>
                            <strong style="color: #059669; font-weight: 700;">95.6%</strong>
                        </div>
                    </div>
                    <div class="progress" style="height: 12px; border-radius: 999px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 95%; border-radius: 999px;"></div>
                    </div>
                    <p class="mt-3 mb-0 text-muted text-sm">Excellent performance! You're on track for a great result.</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow-sm rounded-xl" style="border-radius: 18px; border: none;">
                <div class="card-body p-4">
                    <h5 class="mb-3" style="color: #1e3a8a; font-weight: 700;">Grade Breakdown</h5>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-secondary">Graded</span>
                            <span class="badge badge-success" style="background: #d1fae5; color: #047857; font-weight: 600;">3 / 3</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-secondary">Pending</span>
                            <span class="badge badge-warning" style="background: #fef3c7; color: #b45309; font-weight: 600;">0 / 3</span>
                        </div>
                    </div>
                    <div class="alert alert-success" style="border-radius: 12px; border: 1px solid #d1fae5; background: #f0fdf4; color: #047857; margin-bottom: 0;">
                        <i class="fas fa-check-circle mr-2"></i>
                        All assessments have been graded and submitted.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="sticky-actions d-flex flex-column flex-md-row justify-content-between align-items-center mt-4">
        <a href="{{ route('my.mark') }}" class="btn btn-secondary btn-block btn-md-auto">Back to My Mark</a>
    </div>
</div>
@endsection