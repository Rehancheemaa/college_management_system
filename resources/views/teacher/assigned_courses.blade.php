@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="h3 mb-4">
            <i class="fas fa-book me-2"></i>My Assigned Courses
        </h1>
    </div>
</div>

<!-- Courses Table -->
<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Assigned Courses</h6>
    </div>
    <div class="card-body">
        @if($courses->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Course Code</th>
                            <th>Course Name</th>
                            <th>Department</th>
                            <th>Credits</th>
                            <th>Semester</th>
                            <th>Type</th>
                            <th>Enrolled Students</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($courses as $course)
                            <tr>
                                <td>{{ $course->code }}</td>
                                <td>{{ $course->name }}</td>
                                <td>{{ $course->department->name }}</td>
                                <td>{{ $course->credits }}</td>
                                <td>{{ $course->semester }}</td>
                                <td>
                                    <span class="badge bg-{{ $course->type == 'core' ? 'primary' : ($course->type == 'elective' ? 'success' : 'info') }}">
                                        {{ ucfirst($course->type) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $course->students->count() }} students</span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('teacher.students', ['course_id' => $course->id]) }}" 
                                           class="btn btn-outline-primary" title="Manage Students">
                                            <i class="fas fa-users"></i>
                                        </a>
                                        <a href="{{ route('teacher.attendance', ['course_id' => $course->id]) }}" 
                                           class="btn btn-outline-success" title="Mark Attendance">
                                            <i class="fas fa-calendar-check"></i>
                                        </a>
                                        <a href="{{ route('teacher.results', ['course_id' => $course->id]) }}" 
                                           class="btn btn-outline-warning" title="Manage Results">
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
            <div class="text-center py-5">
                <i class="fas fa-book fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No Courses Assigned</h5>
                <p class="text-muted">You don't have any courses assigned to you yet. Contact the admin for course assignments.</p>
            </div>
        @endif
    </div>
</div>
@endsection
