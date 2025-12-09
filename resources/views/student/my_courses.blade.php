@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="h3 mb-4">
            <i class="fas fa-book me-2"></i>My Courses
        </h1>
    </div>
</div>

<!-- Current Semester Courses -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-calendar-alt me-2"></i>Current Semester Courses
                </h6>
            </div>
            <div class="card-body">
                @if($current_courses->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Course Code</th>
                                    <th>Course Name</th>
                                    <th>Teacher</th>
                                    <th>Department</th>
                                    <th>Credits</th>
                                    <th>Type</th>
                                    <th>Attendance</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($current_courses as $course)
                                    <tr>
                                        <td>{{ $course->code }}</td>
                                        <td>{{ $course->name }}</td>
                                        <td>{{ $course->teacher->user->name }}</td>
                                        <td>{{ $course->department->name }}</td>
                                        <td>{{ $course->credits }}</td>
                                        <td>
                                            <span class="badge bg-{{ $course->type == 'core' ? 'primary' : ($course->type == 'elective' ? 'success' : 'info') }}">
                                                {{ ucfirst($course->type) }}
                                            </span>
                                        </td>
                                        <td>
                                            @php
                                                $attendancePercentage = $attendance_summary[$course->id]['percentage'] ?? 0;
                                            @endphp
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar {{ $attendancePercentage >= 75 ? 'bg-success' : ($attendancePercentage >= 50 ? 'bg-warning' : 'bg-danger') }}" 
                                                     role="progressbar" style="width: {{ $attendancePercentage }}%">
                                                    {{ $attendancePercentage }}%
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('student.attendance', ['course_id' => $course->id]) }}" 
                                                   class="btn btn-outline-info" title="View Attendance">
                                                    <i class="fas fa-calendar-check"></i>
                                                </a>
                                                <a href="{{ route('student.results') }}" 
                                                   class="btn btn-outline-success" title="View Results">
                                                    <i class="fas fa-chart-line"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-book fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No courses enrolled for current semester.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- All Courses History -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-history me-2"></i>All Courses History
                </h6>
            </div>
            <div class="card-body">
                @if($all_courses->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Course Code</th>
                                    <th>Course Name</th>
                                    <th>Teacher</th>
                                    <th>Department</th>
                                    <th>Credits</th>
                                    <th>Semester</th>
                                    <th>Academic Year</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($all_courses as $course)
                                    <tr>
                                        <td>{{ $course->code }}</td>
                                        <td>{{ $course->name }}</td>
                                        <td>{{ $course->teacher->user->name }}</td>
                                        <td>{{ $course->department->name }}</td>
                                        <td>{{ $course->credits }}</td>
                                        <td>{{ $course->pivot->semester }}</td>
                                        <td>{{ $course->pivot->academic_year }}</td>
                                        <td>
                                            <span class="badge bg-{{ $course->pivot->status == 'enrolled' ? 'primary' : ($course->pivot->status == 'completed' ? 'success' : 'secondary') }}">
                                                {{ ucfirst($course->pivot->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                @if($course->pivot->status == 'completed')
                                                    <a href="{{ route('student.results') }}" 
                                                       class="btn btn-outline-success" title="View Results">
                                                        <i class="fas fa-chart-line"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-history fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No course history found.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
