@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="h3 mb-4">
            <i class="fas fa-calendar-check me-2"></i>View Attendance
        </h1>
    </div>
</div>

<!-- Course Selection -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Select Course</h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('teacher.attendance.index') }}">
                    <div class="row">
                        <div class="col-md-8">
                            <select class="form-select" name="course_id" onchange="this.form.submit()">
                                <option value="">Select a course to view attendance</option>
                                @foreach($courses as $courseOption)
                                    <option value="{{ $courseOption->id }}" 
                                            {{ $courseId == $courseOption->id ? 'selected' : '' }}>
                                        {{ $courseOption->name }} ({{ $courseOption->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-2"></i>View Attendance
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@if($course && $attendance->count() > 0)
<!-- Course Information -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-left-primary">
            <div class="card-body">
                <h5 class="text-primary">{{ $course->name }} ({{ $course->code }})</h5>
                <p class="text-muted mb-0">
                    <strong>Department:</strong> {{ $course->department->name }} | 
                    <strong>Credits:</strong> {{ $course->credits }} | 
                    <strong>Semester:</strong> {{ $course->semester }} | 
                    <strong>Total Records:</strong> {{ $attendance->total() }}
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Attendance Records -->
<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Attendance Records</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Student</th>
                        <th>Student ID</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attendance as $record)
                        <tr>
                            <td>{{ $record->date->format('M d, Y') }}</td>
                            <td>{{ $record->student->user->name }}</td>
                            <td>{{ $record->student->student_id }}</td>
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
        
        @if($attendance->hasPages())
            <div class="d-flex justify-content-center">
                {{ $attendance->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('teacher.attendance', ['course_id' => $course->id, 'action' => 'mark']) }}" 
                           class="btn btn-success w-100">
                            <i class="fas fa-plus me-2"></i>Mark New Attendance
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-info w-100" onclick="exportAttendance()">
                            <i class="fas fa-download me-2"></i>Export Records
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-primary w-100" onclick="printAttendance()">
                            <i class="fas fa-print me-2"></i>Print Records
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('teacher.students', ['course_id' => $course->id]) }}" 
                           class="btn btn-warning w-100">
                            <i class="fas fa-users me-2"></i>View Students
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@elseif($course && $attendance->count() == 0)
<!-- No Attendance Records -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body text-center py-5">
                <i class="fas fa-calendar-check fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No Attendance Records</h5>
                <p class="text-muted">No attendance records found for {{ $course->name }}.</p>
                <a href="{{ route('teacher.attendance', ['course_id' => $course->id, 'action' => 'mark']) }}" 
                   class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Mark Attendance
                </a>
            </div>
        </div>
    </div>
</div>

@else
<!-- Select Course Message -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body text-center py-5">
                <i class="fas fa-book fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Select a Course</h5>
                <p class="text-muted">Please select a course from the dropdown above to view attendance records.</p>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
function exportAttendance() {
    // Implementation for exporting attendance records
    console.log('Export attendance records');
}

function printAttendance() {
    window.print();
}
</script>
@endpush
