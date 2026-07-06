<!DOCTYPE html>
<html>
<head>
    <title>Carry Marks Report - {{ $user->name }}</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 14px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #1e3a8a; padding-bottom: 10px; }
        .header h1 { color: #1e3a8a; margin: 0 0 5px 0; font-size: 24px; }
        .header p { margin: 0; color: #64748b; font-size: 14px; }
        .student-info { margin-bottom: 20px; padding: 15px; background-color: #f8fafc; border-radius: 5px; }
        .student-info table { width: 100%; }
        .student-info td { padding: 3px 0; }
        .student-info strong { color: #1e3a8a; }
        
        .course-section { margin-bottom: 30px; page-break-inside: avoid; }
        .course-title { font-size: 18px; color: #fff; background-color: #1e3a8a; padding: 8px 12px; margin-bottom: 10px; border-radius: 3px; }
        
        .marks-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .marks-table th, .marks-table td { border: 1px solid #cbd5e1; padding: 8px 10px; text-align: left; }
        .marks-table th { background-color: #f1f5f9; color: #0f172a; font-weight: bold; }
        .marks-table tr:nth-child(even) { background-color: #f8fafc; }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        .summary-box { background-color: #eef2ff; padding: 10px; text-align: right; font-weight: bold; color: #1e3a8a; border: 1px solid #c7d2fe; border-top: none; }
        
        .badge-success { color: #059669; font-weight: bold; }
        .badge-warning { color: #d97706; font-weight: bold; }
        
        .footer { text-align: center; margin-top: 50px; font-size: 12px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 10px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>UiTM Carry Marks Report</h1>
        <p>Generated on {{ \Carbon\Carbon::now()->format('d M Y, h:i A') }}</p>
    </div>

    <div class="student-info">
        <table>
            <tr>
                <td width="15%"><strong>Student Name</strong></td>
                <td width="35%">: {{ $user->name }}</td>
                <td width="15%"><strong>Student ID</strong></td>
                <td width="35%">: {{ $user->id_number }}</td>
            </tr>
            <tr>
                <td><strong>Email</strong></td>
                <td>: {{ $user->email }}</td>
                <td><strong>Overall Progress</strong></td>
                <td>: {{ $overallProgress }}%</td>
            </tr>
        </table>
    </div>

    @forelse($marksByCourse as $courseCode => $data)
        <div class="course-section">
            <div class="course-title">
                {{ $courseCode }} - {{ $data['course_name'] }}
            </div>
            
            <table class="marks-table">
                <thead>
                    <tr>
                        <th width="40%">Assessment Name</th>
                        <th width="15%" class="text-center">Weightage</th>
                        <th width="15%" class="text-center">Status</th>
                        <th width="30%" class="text-right">Score</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data['marks'] as $mark)
                        <tr>
                            <td>{{ $mark->assessment->name }}</td>
                            <td class="text-center">{{ $mark->assessment->weightage }}%</td>
                            <td class="text-center">
                                @if($mark->status === 'graded')
                                    <span class="badge-success">Graded</span>
                                @else
                                    <span class="badge-warning">Pending</span>
                                @endif
                            </td>
                            <td class="text-right">
                                @if($mark->status === 'graded')
                                    {{ number_format($mark->marks_obtained, 1) }} / {{ number_format($mark->assessment->max_marks, 0) }}
                                @else
                                    -- / {{ number_format($mark->assessment->max_marks, 0) }}
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No assessments recorded for this course.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            
            <div class="summary-box">
                Course Total: {{ number_format($data['total_obtained'], 1) }} / {{ number_format($data['total_max'], 0) }}
                @if($data['total_max'] > 0)
                    ({{ round(($data['total_obtained'] / $data['total_max']) * 100) }}%)
                @endif
            </div>
        </div>
    @empty
        <div class="text-center" style="margin-top: 50px; color: #64748b;">
            <p>You do not have any recorded marks at this time.</p>
        </div>
    @endforelse

    <div class="footer">
        This is a system generated report. No signature is required.
    </div>

</body>
</html>
