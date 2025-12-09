@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="h3 mb-4">
            <i class="fas fa-calendar-check me-2"></i>My Attendance
        </h1>
    </div>
</div>

<!-- Filters -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Filter Attendance</h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('student.attendance.index') }}">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="course_id" class="form-label">Course</label>
                                <select class="form-select" id="course_id" name="course_id">
                                    <option value="">All Courses</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}" {{ $courseId == $course->id ? 'selected' : '' }}>
                                            {{ $course->name }} ({{ $course->code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="semester" class="form-label">Semester</label>
                                <select class="form-select" id="semester" name="semester">
                                    <option value="">All Semesters</option>
                                    <option value="Fall" {{ $semester == 'Fall' ? 'selected' : '' }}>Fall</option>
                                    <option value="Spring" {{ $semester == 'Spring' ? 'selected' : '' }}>Spring</option>
                                    <option value="Summer" {{ $semester == 'Summer' ? 'selected' : '' }}>Summer</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="academic_year" class="form-label">Academic Year</label>
                                <select class="form-select" id="academic_year" name="academic_year">
                                    <option value="">All Years</option>
                                    @for($year = date('Y'); $year >= date('Y') - 5; $year--)
                                        <option value="{{ $year }}" {{ $academic_year == $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search"></i> Filter
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Attendance Summary -->
@if($attendance_summary && count($attendance_summary) > 0)
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-pie me-2"></i>Attendance Summary
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($attendance_summary as $summary)
                        <div class="col-md-4 mb-3">
                            <div class="card border-left-primary">
                                <div class="card-body">
                                    <h6 class="card-title">{{ $summary['course']->name }}</h6>
                                    <p class="text-muted small">{{ $summary['course']->code }}</p>
                                    <div class="progress mb-2" style="height: 20px;">
                                        <div class="progress-bar {{ $summary['percentage'] >= 75 ? 'bg-success' : ($summary['percentage'] >= 50 ? 'bg-warning' : 'bg-danger') }}" 
                                             role="progressbar" style="width: {{ $summary['percentage'] }}%">
                                            {{ $summary['percentage'] }}%
                                        </div>
                                    </div>
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <small class="text-muted">Present</small>
                                            <div class="fw-bold text-success">{{ $summary['present_classes'] }}</div>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted">Total</small>
                                            <div class="fw-bold">{{ $summary['total_classes'] }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Attendance Records -->
@if($attendance && $attendance->count() > 0)
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-list me-2"></i>Attendance Records
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Course</th>
                                <th>Status</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($attendance as $record)
                                <tr>
                                    <td>{{ $record->date->format('M d, Y') }}</td>
                                    <td>{{ $record->course->name }}</td>
                                    <td>
                                        <span class="badge bg-{{ $record->isPresent() ? 'success' : ($record->isExcused() ? 'warning' : 'danger') }}">
                                            {{ ucfirst($record->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $record->remarks ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@elseif($courseId)
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body text-center py-5">
                <i class="fas fa-calendar-check fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No Attendance Records</h5>
                <p class="text-muted">No attendance records found for the selected course and period.</p>
            </div>
        </div>
    </div>
</div>
@else
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body text-center py-5">
                <i class="fas fa-filter fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Select Filters</h5>
                <p class="text-muted">Please select a course and period to view your attendance records.</p>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
