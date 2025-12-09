@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0">My Enrolled Courses</h1>
                <a href="{{ route('student.courses.catalog') }}" class="btn btn-outline-primary">
                    <i class="fas fa-search"></i> Browse Courses
                </a>
            </div>
            <p class="text-muted mb-0">View and manage your current course enrollments</p>
        </div>
    </div>

    <!-- Current Semester Courses -->
    <div class="card mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Current Semester (Fall 2023)</h5>
        </div>
        <div class="card-body p-0">
            @if($enrolledCourses->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Course Code</th>
                                <th>Course Title</th>
                                <th>Instructor</th>
                                <th>Schedule</th>
                                <th>Credits</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($enrolledCourses as $enrollment)
                                @php $course = $enrollment->course @endphp
                                <tr>
                                    <td>{{ $course->course_code }}</td>
                                    <td>
                                        <a href="{{ route('student.courses.show', $course) }}">
                                            {{ $course->name }}
                                        </a>
                                    </td>
                                    <td>
                                        @if($course->teacher)
                                            {{ $course->teacher->user->name }}
                                        @else
                                            TBA
                                        @endif
                                    </td>
                                    <td>
                                        @if($course->schedules && $course->schedules->count() > 0)
                                            @foreach($course->schedules as $schedule)
                                                {{ $schedule->day }} {{ $schedule->start_time }}-{{ $schedule->end_time }}
                                                @if(!$loop->last) <br> @endif
                                            @endforeach
                                        @else
                                            TBA
                                        @endif
                                    </td>
                                    <td>{{ $course->credit_hours }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('student.courses.show', $course) }}" 
                                               class="btn btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="#" class="btn btn-outline-secondary">
                                                <i class="fas fa-book"></i>
                                            </a>
                                            <a href="#" class="btn btn-outline-info">
                                                <i class="fas fa-chart-line"></i>
                                            </a>
                                            <form action="{{ route('student.courses.drop', $course) }}" 
                                                  method="POST" class="d-inline" 
                                                  onsubmit="return confirm('Are you sure you want to drop this course?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger">
                                                    <i class="fas fa-minus-circle"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="fas fa-book-open fa-4x text-muted"></i>
                    </div>
                    <h5>You are not enrolled in any courses this semester.</h5>
                    <p class="text-muted">Browse the <a href="{{ route('student.courses.catalog') }}">course catalog</a> to enroll in courses.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Previous Semesters (if any) -->
    @if($previousEnrollments->count() > 0)
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Previous Semesters</h5>
            </div>
            <div class="card-body p-0">
                <div class="accordion" id="previousSemesters">
                    @foreach($previousEnrollments as $semester => $enrollments)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading{{ $loop->index }}">
                                <button class="accordion-button collapsed" type="button" 
                                        data-bs-toggle="collapse" data-bs-target="#collapse{{ $loop->index }}" 
                                        aria-expanded="false" aria-controls="collapse{{ $loop->index }}">
                                    {{ $semester }}
                                    <span class="badge bg-secondary ms-2">{{ count($enrollments) }} courses</span>
                                </button>
                            </h2>
                            <div id="collapse{{ $loop->index }}" class="accordion-collapse collapse" 
                                 aria-labelledby="heading{{ $loop->index }}" data-bs-parent="#previousSemesters">
                                <div class="accordion-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-sm mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Course</th>
                                                    <th>Title</th>
                                                    <th>Grade</th>
                                                    <th>Credits</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($enrollments as $enrollment)
                                                    @php $course = $enrollment->course @endphp
                                                    <tr>
                                                        <td>{{ $course->course_code }}</td>
                                                        <td>{{ $course->name }}</td>
                                                        <td>
                                                            @if($enrollment->grade)
                                                                <span class="badge bg-{{ $enrollment->grade === 'F' ? 'danger' : 'success' }}">
                                                                    {{ $enrollment->grade }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $course->credit_hours }}</td>
                                                        <td>
                                                            <span class="badge bg-{{ $enrollment->status === 'completed' ? 'success' : 'warning' }}">
                                                                {{ ucfirst($enrollment->status) }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Quick Stats -->
<div class="row mt-4">
    <div class="col-md-4 mb-4">
        <div class="card border-left-primary h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-book fa-2x text-primary"></i>
                    </div>
                    <div>
                        <h6 class="text-uppercase text-muted mb-0">Current Courses</h6>
                        <h3 class="mb-0">{{ $enrolledCourses->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card border-left-success h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-graduation-cap fa-2x text-success"></i>
                    </div>
                    <div>
                        <h6 class="text-uppercase text-muted mb-0">Credits This Semester</h6>
                        <h3 class="mb-0">{{ $enrolledCourses->sum('credit_hours') }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card border-left-info h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-chart-line fa-2x text-info"></i>
                    </div>
                    <div>
                        <h6 class="text-uppercase text-muted mb-0">Current GPA</h6>
                        <h3 class="mb-0">{{ number_format($gpa ?? 0, 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Upcoming Deadlines -->
<div class="card mt-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Upcoming Deadlines</h5>
        <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="card-body">
        @if(count($upcomingDeadlines) > 0)
            <div class="list-group list-group-flush">
                @foreach($upcomingDeadlines as $deadline)
                    <div class="list-group-item px-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">{{ $deadline->title }}</h6>
                                <p class="mb-0 text-muted small">
                                    <i class="far fa-calendar-alt me-1"></i> 
                                    {{ $deadline->due_date->format('M d, Y \a\t h:i A') }}
                                    <span class="mx-2">•</span>
                                    {{ $deadline->course->course_code }}
                                </p>
                            </div>
                            <span class="badge bg-{{ now()->diffInDays($deadline->due_date) < 3 ? 'danger' : 'primary' }}">
                                {{ now()->diffInDays($deadline->due_date) === 0 ? 'Today' : 
                                   now()->diffInDays($deadline->due_date) . ' days left' }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-3">
                <i class="far fa-check-circle fa-3x text-muted mb-3"></i>
                <p class="mb-0">No upcoming deadlines. You're all caught up!</p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    .accordion-button:not(.collapsed) {
        background-color: rgba(13, 110, 253, 0.05);
        color: #0d6efd;
    }
    .border-left-primary {
        border-left: 4px solid #0d6efd;
    }
    .border-left-success {
        border-left: 4px solid #198754;
    }
    .border-left-info {
        border-left: 4px solid #0dcaf0;
    }
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
        margin-bottom: 1.5rem;
    }
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
    }
</style>
@endpush

@push('scripts')
<script>
    // Add any JavaScript functionality here
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush
