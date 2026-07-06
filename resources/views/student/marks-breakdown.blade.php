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
                        @php
                            $totalWeightage = 0;
                            $totalCarryMark = 0;
                            $gradedCount = 0;
                            $pendingCount = 0;
                        @endphp
                        @forelse($assessments as $index => $assessment)
                            @php
                                $mark = $marks->get($assessment->id);
                                $isGraded = $mark && $mark->status === 'graded';
                                $totalWeightage += $assessment->weightage;

                                if ($isGraded) {
                                    $totalCarryMark += $assessment->max_marks > 0
                                        ? ($mark->marks_obtained / $assessment->max_marks) * $assessment->weightage
                                        : 0;
                                    $gradedCount++;
                                } else {
                                    $pendingCount++;
                                }
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $assessment->name }}</td>
                                <td>{{ $assessment->weightage }}%</td>
                                <td>
                                    <strong>{{ $isGraded ? number_format($mark->marks_obtained, 1) : '--' }} / {{ number_format($assessment->max_marks, 0) }}</strong>
                                </td>
                                <td>
                                    @if($isGraded)
                                    <span class="badge badge-success" style="background: #d1fae5; color: #047857; border-radius: 12px;">Graded</span>
                                    @else
                                    <span class="badge badge-warning" style="background: #fef3c7; color: #b45309; border-radius: 12px;">Pending</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No assessments found for this course.</td>
                            </tr>
                        @endforelse
                        @php
                            $breakdownPercent = $totalWeightage > 0 ? round(($totalCarryMark / $totalWeightage) * 100, 1) : 0;
                            $breakdownColor = $breakdownPercent >= 80 ? '#047857' : ($breakdownPercent >= 50 ? '#b45309' : '#dc2626');
                            $breakdownBackground = $breakdownPercent >= 80
                                ? 'linear-gradient(135deg, rgba(16, 185, 129, .08) 0%, rgba(5, 150, 105, .08) 100%)'
                                : ($breakdownPercent >= 50
                                    ? 'linear-gradient(135deg, rgba(245, 158, 11, .12) 0%, rgba(217, 119, 6, .10) 100%)'
                                    : 'linear-gradient(135deg, rgba(239, 68, 68, .10) 0%, rgba(220, 38, 38, .08) 100%)');
                        @endphp
                        <tr style="background: {{ $breakdownBackground }};">
                            <td colspan="2" class="pl-4"><strong style="color: {{ $breakdownColor }}; font-size: 1.05rem;">Total Carry Mark</strong></td>
                            <td><strong style="color: {{ $breakdownColor }}; font-size: 1.05rem;">{{ number_format($totalWeightage, 0) }}%</strong></td>
                            <td colspan="2" class="text-right pr-4"><strong style="color: {{ $breakdownColor }}; font-size: 1.1rem;">{{ number_format($totalCarryMark, 1) }}% / {{ number_format($totalWeightage, 0) }}%</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @php
        $percent = $totalWeightage > 0 ? round(($totalCarryMark / $totalWeightage) * 100, 1) : 0;
        if ($percent >= 80) {
            $summaryColor = '#059669';
            $summaryBarClass = 'bg-success';
            $summaryMessage = "Excellent performance! You're on track for a great result.";
        } elseif ($percent >= 50) {
            $summaryColor = '#b45309';
            $summaryBarClass = 'bg-warning';
            $summaryMessage = 'Good job. Keep going and you can push this higher.';
        } else {
            $summaryColor = '#dc2626';
            $summaryBarClass = 'bg-danger';
            $summaryMessage = 'This mark is still low. Focus on the pending or weaker assessments.';
        }
    @endphp

    <div class="row mt-4">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm rounded-xl" style="border-radius: 18px; border: none;">
                <div class="card-body p-4">
                    <h5 class="mb-3" style="color: #1e3a8a; font-weight: 700;">Performance Summary</h5>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2 text-secondary">
                            <span>Course Code</span>
                            <strong>{{ $course->code }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2 text-secondary">
                            <span>Class</span>
                            <strong>{{ $assessments->first()?->classGroup->class_code ?? $assessments->first()?->classGroup->id ?? 'N/A' }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2 text-secondary">
                            <span>Current Total</span>
                            <strong style="color: {{ $summaryColor }}; font-weight: 700;">{{ number_format($totalCarryMark, 1) }}% / {{ number_format($totalWeightage, 0) }}%</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-0 text-secondary">
                            <span>Percentage</span>
                            <strong style="color: {{ $summaryColor }}; font-weight: 700;">{{ $percent }}%</strong>
                        </div>
                    </div>
                    <div class="progress" style="height: 12px; border-radius: 999px;">
                        <div class="progress-bar {{ $summaryBarClass }}" role="progressbar" style="width: {{ $percent }}%; border-radius: 999px;"></div>
                    </div>
                    <p class="mt-3 mb-0 text-muted text-sm">{{ $summaryMessage }}</p>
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
                            <span class="badge badge-success" style="background: #d1fae5; color: #047857; font-weight: 600;">{{ $gradedCount }} / {{ $assessments->count() }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-secondary">Pending</span>
                            <span class="badge badge-warning" style="background: #fef3c7; color: #b45309; font-weight: 600;">{{ $pendingCount }} / {{ $assessments->count() }}</span>
                        </div>
                    </div>
                    @if($pendingCount === 0 && $assessments->count() > 0)
                    <div class="alert alert-success" style="border-radius: 12px; border: 1px solid #d1fae5; background: #f0fdf4; color: #047857; margin-bottom: 0;">
                        <i class="fas fa-check-circle mr-2"></i>
                        All assessments have been graded and submitted.
                    </div>
                    @else
                    <div class="alert alert-warning" style="border-radius: 12px; border: 1px solid #fef3c7; background: #fffbeb; color: #b45309; margin-bottom: 0;">
                        <i class="fas fa-clock mr-2"></i>
                        Some assessments are pending or ungraded.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="sticky-actions d-flex flex-column flex-md-row justify-content-between align-items-center mt-4">
        <a href="{{ route('my.mark') }}" class="btn btn-secondary btn-block btn-md-auto">Back to My Mark</a>
    </div>
</div>
@endsection
