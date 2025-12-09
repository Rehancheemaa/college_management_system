@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Student Details</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.students.index') }}">Students</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $student->user->name }}</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-primary me-2">
                <i class="fas fa-edit me-1"></i> Edit
            </a>
            <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Students
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    @if($student->user->profile_photo)
                        <img src="{{ asset('storage/' . $student->user->profile_photo) }}" 
                             alt="{{ $student->user->name }}" 
                             class="img-fluid rounded-circle mb-3" 
                             style="width: 150px; height: 150px; object-fit: cover;">
                    @else
                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center mb-3" 
                             style="width: 150px; height: 150px; margin: 0 auto; font-size: 60px;">
                            {{ substr($student->user->name, 0, 1) }}
                        </div>
                    @endif
                    <h4 class="mb-1">{{ $student->user->name }}</h4>
                    <p class="text-muted mb-2">Student ID: {{ $student->student_id }}</p>
                    <p class="mb-2">
                        <span class="badge bg-{{ $student->status === 'active' ? 'success' : ($student->status === 'inactive' ? 'danger' : 'warning') }}">
                            {{ ucfirst($student->status) }}
                        </span>
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Contact Information</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <i class="fas fa-envelope me-2 text-primary"></i>
                        <a href="mailto:{{ $student->user->email }}">{{ $student->user->email }}</a>
                    </p>
                    @if($student->user->phone)
                        <p class="mb-2">
                            <i class="fas fa-phone me-2 text-primary"></i>
                            <a href="tel:{{ $student->user->phone }}">{{ $student->user->phone }}</a>
                        </p>
                    @endif
                    @if($student->department)
                        <p class="mb-2">
                            <i class="fas fa-building me-2 text-primary"></i>
                            {{ $student->department->name }} ({{ $student->department->code }})
                        </p>
                    @endif
                    @if($student->admission_date)
                        <p class="mb-0">
                            <i class="fas fa-calendar-alt me-2 text-primary"></i>
                            Admitted on {{ \Carbon\Carbon::parse($student->admission_date)->format('M d, Y') }}
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" id="studentTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" 
                                    data-bs-target="#profile" type="button" role="tab" 
                                    aria-controls="profile" aria-selected="true">
                                Profile
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="courses-tab" data-bs-toggle="tab" 
                                    data-bs-target="#courses" type="button" role="tab" 
                                    aria-controls="courses" aria-selected="false">
                                Enrolled Courses
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="results-tab" data-bs-toggle="tab" 
                                    data-bs-target="#results" type="button" role="tab" 
                                    aria-controls="results" aria-selected="false">
                                Results
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="studentTabsContent">
                        <!-- Profile Tab -->
                        <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Personal Information</h5>
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="40%">Full Name:</th>
                                            <td>{{ $student->user->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Student ID:</th>
                                            <td>{{ $student->student_id }}</td>
                                        </tr>
                                        <tr>
                                            <th>Date of Birth:</th>
                                            <td>{{ $student->user->date_of_birth ? \Carbon\Carbon::parse($student->user->date_of_birth)->format('M d, Y') : 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Gender:</th>
                                            <td>{{ ucfirst($student->user->gender ?? 'N/A') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Status:</th>
                                            <td>
                                                <span class="badge bg-{{ $student->status === 'active' ? 'success' : ($student->status === 'inactive' ? 'danger' : 'warning') }}">
                                                    {{ ucfirst($student->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h5>Academic Information</h5>
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="40%">Department:</th>
                                            <td>{{ $student->department->name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Admission Date:</th>
                                            <td>{{ \Carbon\Carbon::parse($student->admission_date)->format('M d, Y') }}</td>
                                        </tr>
                                        @if($student->guardian_name)
                                            <tr>
                                                <th>Guardian Name:</th>
                                                <td>{{ $student->guardian_name }}</td>
                                            </tr>
                                            <tr>
                                                <th>Guardian Phone:</th>
                                                <td>{{ $student->guardian_phone ?? 'N/A' }}</td>
                                            </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                            
                            @if($student->user->address || $student->guardian_address)
                                <h5 class="mt-4">Address Information</h5>
                                <div class="row">
                                    @if($student->user->address)
                                        <div class="col-md-6">
                                            <h6>Student Address</h6>
                                            <p class="text-muted">{{ $student->user->address }}</p>
                                        </div>
                                    @endif
                                    @if($student->guardian_address)
                                        <div class="col-md-6">
                                            <h6>Guardian Address</h6>
                                            <p class="text-muted">{{ $student->guardian_address }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <!-- Courses Tab -->
                        <div class="tab-pane fade" id="courses" role="tabpanel" aria-labelledby="courses-tab">
                            @if($student->courses->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Course Code</th>
                                                <th>Course Name</th>
                                                <th>Teacher</th>
                                                <th>Credits</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($student->courses as $course)
                                                <tr>
                                                    <td>{{ $course->code }}</td>
                                                    <td>{{ $course->name }}</td>
                                                    <td>{{ $course->teacher->user->name ?? 'N/A' }}</td>
                                                    <td>{{ $course->credits }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $course->pivot->status === 'enrolled' ? 'success' : 'secondary' }}">
                                                            {{ ucfirst($course->pivot->status) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    This student is not enrolled in any courses yet.
                                </div>
                            @endif
                        </div>

                        <!-- Results Tab -->
                        <div class="tab-pane fade" id="results" role="tabpanel" aria-labelledby="results-tab">
                            @if($student->results->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Course</th>
                                                <th>Grade</th>
                                                <th>Marks</th>
                                                <th>Semester</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($student->results as $result)
                                                <tr>
                                                    <td>{{ $result->course->name ?? 'N/A' }}</td>
                                                    <td>{{ $result->grade ?? 'N/A' }}</td>
                                                    <td>{{ $result->marks_obtained ?? 'N/A' }} / {{ $result->total_marks ?? 'N/A' }}</td>
                                                    <td>{{ $result->semester ?? 'N/A' }}</td>
                                                    <td>{{ $result->result_date ? \Carbon\Carbon::parse($result->result_date)->format('M d, Y') : 'N/A' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    No results found for this student.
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
