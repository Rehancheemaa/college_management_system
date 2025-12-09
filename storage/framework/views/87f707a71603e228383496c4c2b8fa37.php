<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Student Details</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.students.index')); ?>">Students</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo e($student->user->name); ?></li>
                </ol>
            </nav>
        </div>
        <div class="col-md-4 text-end">
            <a href="<?php echo e(route('admin.students.edit', $student->id)); ?>" class="btn btn-primary me-2">
                <i class="fas fa-edit me-1"></i> Edit
            </a>
            <a href="<?php echo e(route('admin.students.index')); ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Students
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <?php if($student->user->profile_photo): ?>
                        <img src="<?php echo e(asset('storage/' . $student->user->profile_photo)); ?>" 
                             alt="<?php echo e($student->user->name); ?>" 
                             class="img-fluid rounded-circle mb-3" 
                             style="width: 150px; height: 150px; object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center mb-3" 
                             style="width: 150px; height: 150px; margin: 0 auto; font-size: 60px;">
                            <?php echo e(substr($student->user->name, 0, 1)); ?>

                        </div>
                    <?php endif; ?>
                    <h4 class="mb-1"><?php echo e($student->user->name); ?></h4>
                    <p class="text-muted mb-2">Student ID: <?php echo e($student->student_id); ?></p>
                    <p class="mb-2">
                        <span class="badge bg-<?php echo e($student->status === 'active' ? 'success' : ($student->status === 'inactive' ? 'danger' : 'warning')); ?>">
                            <?php echo e(ucfirst($student->status)); ?>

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
                        <a href="mailto:<?php echo e($student->user->email); ?>"><?php echo e($student->user->email); ?></a>
                    </p>
                    <?php if($student->user->phone): ?>
                        <p class="mb-2">
                            <i class="fas fa-phone me-2 text-primary"></i>
                            <a href="tel:<?php echo e($student->user->phone); ?>"><?php echo e($student->user->phone); ?></a>
                        </p>
                    <?php endif; ?>
                    <?php if($student->department): ?>
                        <p class="mb-2">
                            <i class="fas fa-building me-2 text-primary"></i>
                            <?php echo e($student->department->name); ?> (<?php echo e($student->department->code); ?>)
                        </p>
                    <?php endif; ?>
                    <?php if($student->admission_date): ?>
                        <p class="mb-0">
                            <i class="fas fa-calendar-alt me-2 text-primary"></i>
                            Admitted on <?php echo e(\Carbon\Carbon::parse($student->admission_date)->format('M d, Y')); ?>

                        </p>
                    <?php endif; ?>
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
                                            <td><?php echo e($student->user->name); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Student ID:</th>
                                            <td><?php echo e($student->student_id); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Date of Birth:</th>
                                            <td><?php echo e($student->user->date_of_birth ? \Carbon\Carbon::parse($student->user->date_of_birth)->format('M d, Y') : 'N/A'); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Gender:</th>
                                            <td><?php echo e(ucfirst($student->user->gender ?? 'N/A')); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Status:</th>
                                            <td>
                                                <span class="badge bg-<?php echo e($student->status === 'active' ? 'success' : ($student->status === 'inactive' ? 'danger' : 'warning')); ?>">
                                                    <?php echo e(ucfirst($student->status)); ?>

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
                                            <td><?php echo e($student->department->name ?? 'N/A'); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Admission Date:</th>
                                            <td><?php echo e(\Carbon\Carbon::parse($student->admission_date)->format('M d, Y')); ?></td>
                                        </tr>
                                        <?php if($student->guardian_name): ?>
                                            <tr>
                                                <th>Guardian Name:</th>
                                                <td><?php echo e($student->guardian_name); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Guardian Phone:</th>
                                                <td><?php echo e($student->guardian_phone ?? 'N/A'); ?></td>
                                            </tr>
                                        <?php endif; ?>
                                    </table>
                                </div>
                            </div>
                            
                            <?php if($student->user->address || $student->guardian_address): ?>
                                <h5 class="mt-4">Address Information</h5>
                                <div class="row">
                                    <?php if($student->user->address): ?>
                                        <div class="col-md-6">
                                            <h6>Student Address</h6>
                                            <p class="text-muted"><?php echo e($student->user->address); ?></p>
                                        </div>
                                    <?php endif; ?>
                                    <?php if($student->guardian_address): ?>
                                        <div class="col-md-6">
                                            <h6>Guardian Address</h6>
                                            <p class="text-muted"><?php echo e($student->guardian_address); ?></p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Courses Tab -->
                        <div class="tab-pane fade" id="courses" role="tabpanel" aria-labelledby="courses-tab">
                            <?php if($student->courses->count() > 0): ?>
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
                                            <?php $__currentLoopData = $student->courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td><?php echo e($course->code); ?></td>
                                                    <td><?php echo e($course->name); ?></td>
                                                    <td><?php echo e($course->teacher->user->name ?? 'N/A'); ?></td>
                                                    <td><?php echo e($course->credits); ?></td>
                                                    <td>
                                                        <span class="badge bg-<?php echo e($course->pivot->status === 'enrolled' ? 'success' : 'secondary'); ?>">
                                                            <?php echo e(ucfirst($course->pivot->status)); ?>

                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    This student is not enrolled in any courses yet.
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Results Tab -->
                        <div class="tab-pane fade" id="results" role="tabpanel" aria-labelledby="results-tab">
                            <?php if($student->results->count() > 0): ?>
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
                                            <?php $__currentLoopData = $student->results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td><?php echo e($result->course->name ?? 'N/A'); ?></td>
                                                    <td><?php echo e($result->grade ?? 'N/A'); ?></td>
                                                    <td><?php echo e($result->marks_obtained ?? 'N/A'); ?> / <?php echo e($result->total_marks ?? 'N/A'); ?></td>
                                                    <td><?php echo e($result->semester ?? 'N/A'); ?></td>
                                                    <td><?php echo e($result->result_date ? \Carbon\Carbon::parse($result->result_date)->format('M d, Y') : 'N/A'); ?></td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    No results found for this student.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\college_management_system\resources\views/admin/students/show.blade.php ENDPATH**/ ?>