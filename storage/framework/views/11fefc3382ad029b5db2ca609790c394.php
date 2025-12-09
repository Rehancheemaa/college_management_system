<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Course Details</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.courses.index')); ?>">Courses</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo e($course->name); ?></li>
                </ol>
            </nav>
        </div>
        <div class="col-md-4 text-end">
            <a href="<?php echo e(route('admin.courses.edit', $course->id)); ?>" class="btn btn-primary me-2">
                <i class="fas fa-edit me-1"></i> Edit
            </a>
            <a href="<?php echo e(route('admin.courses.index')); ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Courses
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mb-3" 
                         style="width: 150px; height: 150px; margin: 0 auto; font-size: 60px;">
                        <?php echo e(substr($course->code, 0, 2)); ?>

                    </div>
                    <h4 class="mb-1"><?php echo e($course->name); ?></h4>
                    <p class="text-muted mb-2"><?php echo e($course->code); ?></p>
                    <p class="mb-2">
                        <span class="badge bg-<?php echo e($course->is_active ? 'success' : 'secondary'); ?>">
                            <?php echo e($course->is_active ? 'Active' : 'Inactive'); ?>

                        </span>
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Course Information</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <i class="fas fa-hashtag me-2 text-primary"></i>
                        <strong>Code:</strong> <?php echo e($course->code); ?>

                    </p>
                    <p class="mb-2">
                        <i class="fas fa-book me-2 text-primary"></i>
                        <strong>Credits:</strong> <?php echo e($course->credits); ?>

                    </p>
                    <p class="mb-2">
                        <i class="fas fa-user-tie me-2 text-primary"></i>
                        <strong>Teacher:</strong> 
                        <?php if($course->teacher): ?>
                            <a href="<?php echo e(route('admin.teachers.show', $course->teacher->id)); ?>">
                                <?php echo e($course->teacher->user->name); ?>

                            </a>
                        <?php else: ?>
                            Not assigned
                        <?php endif; ?>
                    </p>
                    <p class="mb-2">
                        <i class="fas fa-building me-2 text-primary"></i>
                        <strong>Department:</strong> 
                        <?php if($course->department): ?>
                            <a href="<?php echo e(route('admin.departments.show', $course->department->id)); ?>">
                                <?php echo e($course->department->name); ?>

                            </a>
                        <?php else: ?>
                            Not assigned
                        <?php endif; ?>
                    </p>
                    <p class="mb-0">
                        <i class="fas fa-calendar-alt me-2 text-primary"></i>
                        <strong>Semester:</strong> <?php echo e($course->semester ?? 'N/A'); ?>

                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" id="courseTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" 
                                    data-bs-target="#overview" type="button" role="tab" 
                                    aria-controls="overview" aria-selected="true">
                                Overview
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="students-tab" data-bs-toggle="tab" 
                                    data-bs-target="#students" type="button" role="tab" 
                                    aria-controls="students" aria-selected="false">
                                Enrolled Students (<?php echo e($course->students->count()); ?>)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="syllabus-tab" data-bs-toggle="tab" 
                                    data-bs-target="#syllabus" type="button" role="tab" 
                                    aria-controls="syllabus" aria-selected="false">
                                Syllabus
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
                    <div class="tab-content" id="courseTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <h5>About <?php echo e($course->name); ?></h5>
                            <p class="text-muted">
                                <?php echo e($course->description ?? 'No description available.'); ?>

                            </p>
                            
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="card bg-light mb-3">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="text-muted mb-0">Enrolled Students</h6>
                                                    <h3 class="mb-0"><?php echo e($course->students->count()); ?></h3>
                                                </div>
                                                <div class="bg-primary bg-opacity-10 p-3 rounded">
                                                    <i class="fas fa-users text-primary"></i>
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
                                                    <h6 class="text-muted mb-0">Credits</h6>
                                                    <h3 class="mb-0"><?php echo e($course->credits); ?></h3>
                                                </div>
                                                <div class="bg-success bg-opacity-10 p-3 rounded">
                                                    <i class="fas fa-star text-success"></i>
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
                                                    <h6 class="text-muted mb-0">Duration</h6>
                                                    <h3 class="mb-0"><?php echo e($course->duration ?? 'N/A'); ?></h3>
                                                </div>
                                                <div class="bg-info bg-opacity-10 p-3 rounded">
                                                    <i class="fas fa-clock text-info"></i>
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
                                                        <span class="badge bg-<?php echo e($course->is_active ? 'success' : 'secondary'); ?>">
                                                            <?php echo e($course->is_active ? 'Active' : 'Inactive'); ?>

                                                        </span>
                                                    </h3>
                                                </div>
                                                <div class="bg-<?php echo e($course->is_active ? 'success' : 'secondary'); ?> bg-opacity-10 p-3 rounded">
                                                    <i class="fas <?php echo e($course->is_active ? 'fa-check-circle text-success' : 'fa-times-circle text-secondary'); ?>"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php if($course->prerequisites->count() > 0): ?>
                                <div class="mt-4">
                                    <h5>Prerequisites</h5>
                                    <div class="list-group">
                                        <?php $__currentLoopData = $course->prerequisites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prerequisite): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <a href="<?php echo e(route('admin.courses.show', $prerequisite->id)); ?>" class="list-group-item list-group-item-action">
                                                <?php echo e($prerequisite->code); ?> - <?php echo e($prerequisite->name); ?>

                                            </a>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Students Tab -->
                        <div class="tab-pane fade" id="students" role="tabpanel" aria-labelledby="students-tab">
                            <?php if($course->students->count() > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Student ID</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Enrollment Date</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $course->students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td><?php echo e($loop->iteration); ?></td>
                                                    <td><?php echo e($student->student_id); ?></td>
                                                    <td>
                                                        <a href="<?php echo e(route('admin.students.show', $student->id)); ?>">
                                                            <?php echo e($student->user->name); ?>

                                                        </a>
                                                    </td>
                                                    <td><?php echo e($student->user->email); ?></td>
                                                    <td><?php echo e($student->pivot->enrolled_at ? \Carbon\Carbon::parse($student->pivot->enrolled_at)->format('M d, Y') : 'N/A'); ?></td>
                                                    <td>
                                                        <span class="badge bg-<?php echo e($student->pivot->status === 'enrolled' ? 'success' : 'secondary'); ?>">
                                                            <?php echo e(ucfirst($student->pivot->status)); ?>

                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    No students are currently enrolled in this course.
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Syllabus Tab -->
                        <div class="tab-pane fade" id="syllabus" role="tabpanel" aria-labelledby="syllabus-tab">
                            <?php if($course->syllabus): ?>
                                <div class="mb-3">
                                    <h5>Course Syllabus</h5>
                                    <div class="card">
                                        <div class="card-body">
                                            <?php echo $course->syllabus; ?>

                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="mb-3">
                                <h5>Course Outline</h5>
                                <?php if($course->courseOutline && $course->courseOutline->count() > 0): ?>
                                    <div class="accordion" id="courseOutlineAccordion">
                                        <?php $__currentLoopData = $course->courseOutline; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $week => $topics): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="heading<?php echo e($week); ?>">
                                                    <button class="accordion-button <?php echo e($week !== 1 ? 'collapsed' : ''); ?>" 
                                                            type="button" 
                                                            data-bs-toggle="collapse" 
                                                            data-bs-target="#collapse<?php echo e($week); ?>" 
                                                            aria-expanded="<?php echo e($week === 1 ? 'true' : 'false'); ?>" 
                                                            aria-controls="collapse<?php echo e($week); ?>">
                                                        Week <?php echo e($week); ?>

                                                    </button>
                                                </h2>
                                                <div id="collapse<?php echo e($week); ?>" 
                                                     class="accordion-collapse collapse <?php echo e($week === 1 ? 'show' : ''); ?>" 
                                                     aria-labelledby="heading<?php echo e($week); ?>" 
                                                     data-bs-parent="#courseOutlineAccordion">
                                                    <div class="accordion-body">
                                                        <ul class="list-unstyled">
                                                            <?php $__currentLoopData = $topics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $topic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <li class="mb-2">
                                                                    <i class="fas fa-circle text-primary me-2" style="font-size: 0.5rem;"></i>
                                                                    <?php echo e($topic); ?>

                                                                </li>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-info">
                                        No course outline available.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Results Tab -->
                        <div class="tab-pane fade" id="results" role="tabpanel" aria-labelledby="results-tab">
                            <?php if($course->results && $course->results->count() > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Student</th>
                                                <th>Marks Obtained</th>
                                                <th>Total Marks</th>
                                                <th>Grade</th>
                                                <th>Semester</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $course->results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td>
                                                        <a href="<?php echo e(route('admin.students.show', $result->student_id)); ?>">
                                                            <?php echo e($result->student->user->name); ?>

                                                        </a>
                                                    </td>
                                                    <td><?php echo e($result->marks_obtained); ?></td>
                                                    <td><?php echo e($result->total_marks); ?></td>
                                                    <td>
                                                        <span class="badge bg-<?php echo e($result->grade === 'A' ? 'success' : 
                                                            (in_array($result->grade, ['B', 'C']) ? 'info' : 
                                                            (in_array($result->grade, ['D', 'E']) ? 'warning' : 'danger'))); ?>">
                                                            <?php echo e($result->grade); ?>

                                                        </span>
                                                    </td>
                                                    <td><?php echo e($result->semester); ?></td>
                                                    <td><?php echo e($result->result_date ? \Carbon\Carbon::parse($result->result_date)->format('M d, Y') : 'N/A'); ?></td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    No results available for this course yet.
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

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\college_management_system\resources\views/admin/course_details.blade.php ENDPATH**/ ?>