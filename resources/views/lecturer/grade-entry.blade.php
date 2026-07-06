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

    {{-- Success Alert --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    @php
        $totalMaxMarks = $assessments->sum('max_marks');
        $studentTotals = [];
        $totalSum = 0;
        $highestScore = 0;

        foreach ($students as $student) {
            $sum = 0;
            foreach ($assessments as $assessment) {
                $sum += $student['assessment_' . $assessment->id] ?? 0;
            }
            $studentTotals[] = $sum;
            $totalSum += $sum;
            if ($sum > $highestScore) $highestScore = $sum;
        }

        $classAverage = count($studentTotals) > 0 ? $totalSum / count($studentTotals) : 0;

        sort($studentTotals);
        $count = count($studentTotals);
        $medianScore = 0;
        if ($count > 0) {
            $medianScore = ($count % 2 == 0)
                ? ($studentTotals[$count/2 - 1] + $studentTotals[$count/2]) / 2
                : $studentTotals[floor($count/2)];
        }
    @endphp

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 rounded">
                <div class="card-body text-center">
                    <div class="text-primary mb-2"><i class="fas fa-chart-line fa-2x"></i></div>
                    <h6 class="text-secondary text-uppercase">Class Average</h6>
                    <h3 class="fw-bold">{{ number_format($classAverage, 1) }}<span class="text-muted" style="font-size: 0.75rem;"> / {{ number_format($totalMaxMarks, 0) }}</span></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 rounded">
                <div class="card-body text-center">
                    <div class="text-info mb-2"><i class="fas fa-chart-bar fa-2x"></i></div>
                    <h6 class="text-secondary text-uppercase">Median Score</h6>
                    <h3 class="fw-bold">{{ number_format($medianScore, 1) }}<span class="text-muted" style="font-size: 0.75rem;"> / {{ number_format($totalMaxMarks, 0) }}</span></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 rounded">
                <div class="card-body text-center">
                    <div class="text-success mb-2"><i class="fas fa-medal fa-2x"></i></div>
                    <h6 class="text-secondary text-uppercase">Highest Score</h6>
                    <h3 class="fw-bold">{{ number_format($highestScore, 1) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Grade Table wrapped in a form -->
    <form method="POST" action="{{ route('grade.save', ['course' => $course['code'], 'classId' => $class['real_id']]) }}" id="gradeForm" novalidate>
        @csrf
        <div class="card shadow-sm border-0 rounded">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-clean mb-0" id="gradeTable">
                        <thead>
                            <tr>
                                <th style="width: 60px;">S/N</th>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                @foreach ($assessments as $assessment)
                                    <th style="width: 130px;">
                                        {{ $assessment->name }}<br>
                                        <small class="text-muted">max {{ $assessment->max_marks }} | {{ $assessment->weightage }}%</small>
                                    </th>
                                @endforeach
                                <th style="width: 90px;">Total<br><small class="text-muted">/ {{ $totalMaxMarks }}</small></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($students as $index => $student)
                                @php $studentDbId = $student['db_id']; $studentTotal = 0; @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $student['id'] }}</td>
                                    <td>{{ $student['name'] }}</td>
                                    @foreach ($assessments as $assessment)
                                        @php
                                            $val = $student['assessment_' . $assessment->id];
                                            $studentTotal += $val ?? 0;
                                        @endphp
                                        <td>
                                            <input type="number"
                                                class="form-control form-control-sm mark-input"
                                                name="marks[{{ $studentDbId }}][{{ $assessment->id }}]"
                                                min="0"
                                                max="{{ $assessment->max_marks }}"
                                                step="0.01"
                                                value="{{ $val ?? '' }}"
                                                placeholder="—"
                                                data-original="{{ $val ?? '' }}"
                                                data-row="{{ $index }}"
                                                data-col="{{ $loop->index }}">
                                        </td>
                                    @endforeach
                                    <td class="align-middle">
                                        <span class="badge badge-pill badge-primary total-badge" id="total-{{ $index }}">{{ number_format($studentTotal, 1) }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if ($assessments->isEmpty())
            <div class="alert alert-warning mt-3">
                No assessments created for this class yet. Go to <a href="{{ route('assessment') }}">Assessments</a> to create one first.
            </div>
        @endif

        <div class="sticky-actions d-flex flex-column flex-md-row justify-content-between align-items-center mt-4">
            <a href="{{ route('grade.classes', ['course' => $course['code']]) }}" class="btn btn-secondary btn-block btn-md-auto mb-3 mb-md-0">Back</a>
            <div class="d-flex flex-column flex-sm-row align-items-center w-100 w-sm-auto justify-content-sm-end">
                <a href="{{ route('grade.export', ['course' => $course['code'], 'classId' => $class['real_id']]) }}" class="btn btn-success ml-sm-3 mb-3 mb-sm-0">
                    <i class="fas fa-file-excel mr-1"></i> Export to Excel
                </a>
                <button type="submit" class="btn btn-primary ml-sm-3">
                    <i class="fas fa-save mr-1"></i> Save Marks
                </button>
            </div>
        </div>
    </form>
</div>

<script>
// Live-update per-row total when a mark input changes
document.querySelectorAll('.mark-input').forEach(function(input) {
    input.addEventListener('input', function() {
        var row = this.closest('tr');
        var inputs = row.querySelectorAll('.mark-input');
        var total = 0;
        inputs.forEach(function(inp) {
            var v = parseFloat(inp.value);
            if (!isNaN(v)) total += v;
        });
        var badge = row.querySelector('.badge');
        if (badge) badge.textContent = total.toFixed(1);
    });
});

document.getElementById('gradeForm').addEventListener('submit', function() {
    document.querySelectorAll('.mark-input').forEach(function(input) {
        if (input.value === input.dataset.original) {
            input.disabled = true;
        }
    });
});
</script>
@endsection
