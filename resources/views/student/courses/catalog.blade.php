@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0">Course Catalog</h1>
                <a href="{{ route('student.courses.enrolled') }}" class="btn btn-primary">
                    <i class="fas fa-book-reader"></i> My Enrolled Courses
                </a>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('student.courses.catalog') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="department" class="form-label">Department</label>
                    <select name="department" id="department" class="form-select">
                        <option value="">All Departments</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ request('department') == $department->id ? 'selected' : '' }}>
                                {{ $department->code }} - {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="level" class="form-label">Level</label>
                    <select name="level" id="level" class="form-select">
                        <option value="">All Levels</option>
                        @for($i = 1; $i <= 4; $i++)
                            <option value="{{ $i }}" {{ request('level') == $i ? 'selected' : '' }}>
                                Level {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="search" class="form-label">Search</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Search courses..." value="{{ request('search') }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Course List -->
    <div class="card">
        <div class="card-body p-0">
            @if($availableCourses->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Course Code</th>
                                <th>Course Title</th>
                                <th>Department</th>
                                <th>Credits</th>
                                <th>Instructor</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($availableCourses as $course)
                                <tr>
                                    <td>{{ $course->course_code }}</td>
                                    <td>
                                        <a href="{{ route('student.courses.show', $course) }}">
                                            {{ $course->name }}
                                        </a>
                                    </td>
                                    <td>{{ $course->department->code }}</td>
                                    <td>{{ $course->credit_hours }}</td>
                                    <td>{{ $course->teacher ? $course->teacher->user->name : 'TBA' }}</td>
                                    <td>
                                        <a href="{{ route('student.courses.show', $course) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <form action="{{ route('student.courses.enroll', $course) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="fas fa-plus-circle"></i> Enroll
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $availableCourses->withQueryString()->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="fas fa-book fa-4x text-muted"></i>
                    </div>
                    <h5>No courses available for enrollment at the moment.</h5>
                    <p class="text-muted">Please check back later or contact your academic advisor.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-submit form when filters change
    document.getElementById('department').addEventListener('change', function() {
        this.form.submit();
    });
    
    document.getElementById('level').addEventListener('change', function() {
        this.form.submit();
    });
</script>
@endpush
