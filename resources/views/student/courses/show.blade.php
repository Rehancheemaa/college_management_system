@extends('layouts.student')

@section('content')
<div class="container-fluid">
    <!-- Course Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('student.courses.catalog') }}">Course Catalog</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $course->course_code }}</li>
                        </ol>
                    </nav>
                    <h1 class="h3 mb-0">{{ $course->name }}</h1>
                    <p class="text-muted mb-0">{{ $course->department->name }} • {{ $course->credit_hours }} Credits</p>
                </div>
                <div>
                    @if($isEnrolled)
                        <form action="{{ route('student.courses.drop', $course) }}" method="POST" class="d-inline" 
                              onsubmit="return confirm('Are you sure you want to drop this course?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-minus-circle"></i> Drop Course
                            </button>
                        </form>
                    @else
                        <form action="{{ route('student.courses.enroll', $course) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-plus-circle"></i> Enroll in Course
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Course Overview -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Course Overview</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6>Description</h6>
                        <p>{{ $course->description ?? 'No description available.' }}</p>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Course Details</h6>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <strong>Course Code:</strong> {{ $course->course_code }}
                                </li>
                                <li class="mb-2">
                                    <strong>Credit Hours:</strong> {{ $course->credit_hours }}
                                </li>
                                <li class="mb-2">
                                    <strong>Department:</strong> {{ $course->department->name }}
                                </li>
                                <li class="mb-2">
                                    <strong>Level:</strong> {{ $course->level }}
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>Instructor</h6>
                            @if($course->teacher)
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-lg me-3">
                                        <img src="{{ $course->teacher->user->profile_photo_url ?? asset('images/default-avatar.png') }}" 
                                             alt="{{ $course->teacher->user->name }}" 
                                             class="rounded-circle">
                                    </div>
                                    <div>
                                        <h6 class="mb-0">{{ $course->teacher->user->name }}</h6>
                                        <p class="text-muted mb-0">{{ $course->teacher->designation ?? 'Instructor' }}</p>
                                        <a href="mailto:{{ $course->teacher->user->email }}" class="text-primary small">
                                            <i class="fas fa-envelope"></i> {{ $course->teacher->user->email }}
                                        </a>
                                    </div>
                                </div>
                            @else
                                <p class="text-muted">Instructor to be announced</p>
                            @endif
                        </div>
                    </div>

                    @if($course->prerequisites->count() > 0)
                        <div class="mt-4">
                            <h6>Prerequisites</h6>
                            <ul class="list-group list-group-flush">
                                @foreach($course->prerequisites as $prerequisite)
                                    <li class="list-group-item px-0">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>{{ $prerequisite->course_code }}</strong> - 
                                                {{ $prerequisite->name }}
                                            </div>
                                            @if($isEnrolled && in_array($prerequisite->id, $completedCourses))
                                                <span class="badge bg-success">Completed</span>
                                            @elseif($isEnrolled)
                                                <span class="badge bg-warning">Not Completed</span>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Course Content (visible to enrolled students) -->
            @if($isEnrolled)
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Course Content</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <!-- Modules or weeks would be listed here -->
                            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Week 1: Introduction</h6>
                                    <p class="mb-0 text-muted small">Course overview and expectations</p>
                                </div>
                                <span class="badge bg-primary rounded-pill">Available</span>
                            </a>
                            <!-- More modules would be listed here -->
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Course Actions -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h6 class="mb-0">Course Actions</h6>
                </div>
                <div class="list-group list-group-flush">
                    @if($isEnrolled)
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-tasks me-2"></i> View Assignments
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-chart-line me-2"></i> View Grades
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-users me-2"></i> Class Discussions
                        </a>
                        <a href="#" class="list-group-item list-group-item-action" data-bs-toggle="modal" data-bs-target="#contactInstructorModal">
                            <i class="fas fa-envelope me-2"></i> Contact Instructor
                        </a>
                    @else
                        <div class="p-3 text-center">
                            <p>Enroll in this course to access all features including assignments, grades, and discussions.</p>
                            <form action="{{ route('student.courses.enroll', $course) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-plus-circle"></i> Enroll Now
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Course Schedule -->
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h6 class="mb-0">Schedule</h6>
                </div>
                <div class="card-body">
                    @if($course->schedules && $course->schedules->count() > 0)
                        @foreach($course->schedules as $schedule)
                            <div class="mb-3">
                                <div class="d-flex align-items-center mb-1">
                                    <i class="fas fa-calendar-day text-primary me-2"></i>
                                    <strong>{{ $schedule->day }}</strong>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="far fa-clock text-muted me-2"></i>
                                    <span>{{ $schedule->start_time }} - {{ $schedule->end_time }}</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-map-marker-alt text-muted me-2"></i>
                                    <span>{{ $schedule->room ?? 'Room TBD' }}</span>
                                </div>
                            </div>
                            @if(!$loop->last)
                                <hr class="my-2">
                            @endif
                        @endforeach
                    @else
                        <p class="text-muted mb-0">Schedule not available yet.</p>
                    @endif
                </div>
            </div>

            <!-- Course Resources -->
            @if($isEnrolled && $course->resources->count() > 0)
                <div class="card">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">Course Resources</h6>
                    </div>
                    <div class="list-group list-group-flush">
                        @foreach($course->resources as $resource)
                            <a href="{{ $resource->file_url }}" class="list-group-item list-group-item-action" target="_blank">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-file-{{ $resource->type === 'pdf' ? 'pdf' : 'word' }} text-danger me-2"></i>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between">
                                            <span>{{ $resource->title }}</span>
                                            <small class="text-muted">{{ strtoupper($resource->type) }}</small>
                                        </div>
                                        <small class="text-muted">{{ $resource->created_at->format('M d, Y') }}</small>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Contact Instructor Modal -->
@if($isEnrolled && $course->teacher)
<div class="modal fade" id="contactInstructorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Contact Instructor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('student.messages.send') }}" method="POST">
                @csrf
                <input type="hidden" name="recipient_id" value="{{ $course->teacher->user_id }}">
                <input type="hidden" name="subject" value="Question about {{ $course->course_code }} - {{ $course->name }}">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="message" class="form-label">Your Message</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required 
                                  placeholder="Type your message here..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('styles')
<style>
    .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        overflow: hidden;
    }
    .avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .list-group-item-action:hover {
        background-color: #f8f9fa;
    }
</style>
@endpush
