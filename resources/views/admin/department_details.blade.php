@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Department Details</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.departments.index') }}">Departments</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $department->name }}</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.departments.edit', $department->id) }}" class="btn btn-primary me-2">
                <i class="fas fa-edit me-1"></i> Edit
            </a>
            <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Departments
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mb-3" 
                         style="width: 150px; height: 150px; margin: 0 auto; font-size: 60px;">
                        {{ substr($department->name, 0, 1) }}
                    </div>
                    <h4 class="mb-1">{{ $department->name }}</h4>
                    <p class="text-muted mb-2">{{ $department->code }}</p>
                    <p class="mb-2">
                        <span class="badge bg-{{ $department->is_active ? 'success' : 'danger' }}">
                            {{ $department->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Department Information</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <i class="fas fa-hashtag me-2 text-primary"></i>
                        <strong>Code:</strong> {{ $department->code }}
                    </p>
                    <p class="mb-2">
                        <i class="fas fa-calendar me-2 text-primary"></i>
                        <strong>Established:</strong> 
                        {{ $department->established_date ? \Carbon\Carbon::parse($department->established_date)->format('M d, Y') : 'N/A' }}
                    </p>
                    @if($department->head && $department->head->user)
                    <p class="mb-2">
                        <i class="fas fa-user-tie me-2 text-primary"></i>
                        <strong>Head of Department:</strong> 
                        {{ $department->head->user->name }}
                    </p>
                    @endif
                    <p class="mb-2">
                        <i class="fas fa-phone me-2 text-primary"></i>
                        <strong>Contact Phone:</strong> 
                        {{ $department->contact_phone ?? 'N/A' }}
                    </p>
                    <p class="mb-0">
                        <i class="fas fa-envelope me-2 text-primary"></i>
                        <strong>Email:</strong> 
                        {{ $department->contact_email ?? 'N/A' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" id="departmentTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" 
                                    data-bs-target="#overview" type="button" role="tab" 
                                    aria-controls="overview" aria-selected="true">
                                Overview
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="teachers-tab" data-bs-toggle="tab" 
                                    data-bs-target="#teachers" type="button" role="tab" 
                                    aria-controls="teachers" aria-selected="false">
                                Teachers ({{ $department->teachers->count() }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="students-tab" data-bs-toggle="tab" 
                                    data-bs-target="#students" type="button" role="tab" 
                                    aria-controls="students" aria-selected="false">
                                Students ({{ $department->students->count() }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="courses-tab" data-bs-toggle="tab" 
                                    data-bs-target="#courses" type="button" role="tab" 
                                    aria-controls="courses" aria-selected="false">
                                Courses ({{ $department->courses->count() }})
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="departmentTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <h5>About {{ $department->name }}</h5>
                            <p class="text-muted">
                                {{ $department->description ?? 'No description available.' }}
                            </p>
                            
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="card bg-light mb-3">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="text-muted mb-0">Total Teachers</h6>
                                                    <h3 class="mb-0">{{ $department->teachers->count() }}</h3>
                                                </div>
                                                <div class="bg-primary bg-opacity-10 p-3 rounded">
                                                    <i class="fas fa-chalkboard-teacher text-primary"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card bg-light mb-3">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="text-muted mb-0">Total Students</h6>
                                                    <h3 class="mb-0">{{ $department->students->count() }}</h3>
                                                </div>
                                                <div class="bg-success bg-opacity-10 p-3 rounded">
                                                    <i class="fas fa-user-graduate text-success"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card bg-light mb-3">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="text-muted mb-0">Total Courses</h6>
                                                    <h3 class="mb-0">{{ $department->courses->count() }}</h3>
                                                </div>
                                                <div class="bg-info bg-opacity-10 p-3 rounded">
                                                    <i class="fas fa-book text-info"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card bg-light mb-3">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="text-muted mb-0">Status</h6>
                                                    <h3 class="mb-0">
                                                        <span class="badge bg-{{ $department->is_active ? 'success' : 'danger' }}">
                                                            {{ $department->is_active ? 'Active' : 'Inactive' }}
                                                        </span>
                                                    </h3>
                                                </div>
                                                <div class="bg-{{ $department->is_active ? 'success' : 'danger' }} bg-opacity-10 p-3 rounded">
                                                    <i class="fas {{ $department->is_active ? 'fa-check-circle text-success' : 'fa-times-circle text-danger' }}"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Teachers Tab -->
                        <div class="tab-pane fade" id="teachers" role="tabpanel" aria-labelledby="teachers-tab">
                            @if($department->teachers->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($department->teachers as $teacher)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        <a href="{{ route('admin.teachers.show', $teacher->id) }}">
                                                            {{ $teacher->user->name }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $teacher->user->email }}</td>
                                                    <td>{{ $teacher->user->phone ?? 'N/A' }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $teacher->status === 'active' ? 'success' : 'danger' }}">
                                                            {{ ucfirst($teacher->status) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    No teachers found in this department.
                                </div>
                            @endif
                        </div>

                        <!-- Students Tab -->
                        <div class="tab-pane fade" id="students" role="tabpanel" aria-labelledby="students-tab">
                            @if($department->students->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Student ID</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Admission Date</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($department->students as $student)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $student->student_id }}</td>
                                                    <td>
                                                        <a href="{{ route('admin.students.show', $student->id) }}">
                                                            {{ $student->user->name }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $student->user->email }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($student->admission_date)->format('M d, Y') }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $student->status === 'active' ? 'success' : 'danger' }}">
                                                            {{ ucfirst($student->status) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    No students found in this department.
                                </div>
                            @endif
                        </div>

                        <!-- Courses Tab -->
                        <div class="tab-pane fade" id="courses" role="tabpanel" aria-labelledby="courses-tab">
                            @if($department->courses->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Course Code</th>
                                                <th>Course Name</th>
                                                <th>Credits</th>
                                                <th>Teacher</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($department->courses as $course)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $course->code }}</td>
                                                    <td>{{ $course->name }}</td>
                                                    <td>{{ $course->credits }}</td>
                                                    <td>
                                                        @if($course->teacher)
                                                            <a href="{{ route('admin.teachers.show', $course->teacher->id) }}">
                                                                {{ $course->teacher->user->name }}
                                                            </a>
                                                        @else
                                                            N/A
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-{{ $course->is_active ? 'success' : 'secondary' }}">
                                                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    No courses found in this department.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush
