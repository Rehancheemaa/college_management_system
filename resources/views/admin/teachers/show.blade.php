@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Teacher Details</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.teachers.index') }}">Teachers</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $teacher->user->name }}</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="btn btn-primary me-2">
                <i class="fas fa-edit me-1"></i> Edit
            </a>
            <a href="{{ route('admin.teachers.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Teachers
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    @if($teacher->user->profile_photo)
                        <img src="{{ asset('storage/' . $teacher->user->profile_photo) }}" 
                             alt="{{ $teacher->user->name }}" 
                             class="img-fluid rounded-circle mb-3" 
                             style="width: 150px; height: 150px; object-fit: cover;">
                    @else
                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center mb-3" 
                             style="width: 150px; height: 150px; margin: 0 auto; font-size: 60px;">
                            {{ substr($teacher->user->name, 0, 1) }}
                        </div>
                    @endif
                    <h4 class="mb-1">{{ $teacher->user->name }}</h4>
                    <p class="text-muted mb-2">{{ ucfirst(str_replace('_', ' ', $teacher->designation)) }}</p>
                    <p class="mb-2">
                        <span class="badge bg-{{ $teacher->status === 'active' ? 'success' : ($teacher->status === 'on_leave' ? 'warning' : ($teacher->status === 'inactive' ? 'secondary' : 'danger')) }}">
                            {{ ucfirst(str_replace('_', ' ', $teacher->status)) }}
                        </span>
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Contact Information</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <i class="fas fa-envelope me-2 text-primary"></i>
                        <a href="mailto:{{ $teacher->user->email }}">{{ $teacher->user->email }}</a>
                    </p>
                    @if($teacher->user->phone)
                        <p class="mb-2">
                            <i class="fas fa-phone me-2 text-primary"></i>
                            <a href="tel:{{ $teacher->user->phone }}">{{ $teacher->user->phone }}</a>
                        </p>
                    @endif
                    @if($teacher->department)
                        <p class="mb-2">
                            <i class="fas fa-building me-2 text-primary"></i>
                            {{ $teacher->department->name }} ({{ $teacher->department->code }})
                        </p>
                    @endif
                    @if($teacher->joining_date)
                        <p class="mb-0">
                            <i class="fas fa-calendar-alt me-2 text-primary"></i>
                            Joined on {{ \Carbon\Carbon::parse($teacher->joining_date)->format('M d, Y') }}
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" id="teacherTabs" role="tablist">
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
                                Assigned Courses
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="teacherTabsContent">
                        <!-- Profile Tab -->
                        <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Personal Information</h5>
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="40%">Employee ID:</th>
                                            <td>{{ $teacher->employee_id }}</td>
                                        </tr>
                                        <tr>
                                            <th>Date of Birth:</th>
                                            <td>{{ $teacher->user->date_of_birth ? \Carbon\Carbon::parse($teacher->user->date_of_birth)->format('M d, Y') : 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Gender:</th>
                                            <td>{{ ucfirst($teacher->user->gender ?? 'N/A') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Designation:</th>
                                            <td>{{ ucfirst(str_replace('_', ' ', $teacher->designation)) }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h5>Professional Information</h5>
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="40%">Qualification:</th>
                                            <td>{{ $teacher->qualification ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Joining Date:</th>
                                            <td>{{ \Carbon\Carbon::parse($teacher->joining_date)->format('M d, Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Experience:</th>
                                            <td>
                                                {{ \Carbon\Carbon::parse($teacher->joining_date)->diffInYears(now()) }} years
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            @if($teacher->user->address)
                                <div class="mt-4">
                                    <h5>Address</h5>
                                    <p class="mb-0">{{ $teacher->user->address }}</p>
                                </div>
                            @endif
                        </div>

                        <!-- Courses Tab -->
                        <div class="tab-pane fade" id="courses" role="tabpanel" aria-labelledby="courses-tab">
                            @if($teacher->courses && $teacher->courses->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Course Code</th>
                                                <th>Course Name</th>
                                                <th>Credit Hours</th>
                                                <th>Semester</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($teacher->courses as $course)
                                                <tr>
                                                    <td>{{ $course->code }}</td>
                                                    <td>
                                                        <a href="{{ route('admin.courses.show', $course->id) }}">
                                                            {{ $course->name }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $course->credit_hours }}</td>
                                                    <td>{{ ucfirst($course->pivot->semester) }}</td>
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
                                <div class="alert alert-info mb-0">
                                    No courses assigned to this teacher yet.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Initialize tabs
    var tabEl = document.querySelector('button[data-bs-toggle="tab"]');
    if (tabEl) {
        tabEl.addEventListener('shown.bs.tab', function (event) {
            event.target // newly activated tab
            event.relatedTarget // previous active tab
        });
    }
</script>
@endpush

@endsection
