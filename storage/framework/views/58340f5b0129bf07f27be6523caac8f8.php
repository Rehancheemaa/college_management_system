

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <h1 class="h3 mb-4">
            <i class="fas fa-user-graduate me-2"></i>Student Dashboard
        </h1>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Enrolled Courses
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo e($stats['enrolled_courses']); ?>

                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-book fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Completed Courses
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo e($stats['completed_courses']); ?>

                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Current CGPA
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo e(isset($stats['current_cgpa']) ? number_format($stats['current_cgpa'], 2) : '0.00'); ?>

                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Total Credits
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo e($stats['total_credits'] ?? 0); ?>

                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-certificate fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-bolt me-2"></i>Quick Actions
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo e(route('student.courses.index')); ?>" class="btn btn-primary w-100">
                            <i class="fas fa-book me-2"></i>My Courses
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo e(route('student.results.index')); ?>" class="btn btn-success w-100">
                            <i class="fas fa-chart-line me-2"></i>View Results
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo e(route('student.attendance.index')); ?>" class="btn btn-info w-100">
                            <i class="fas fa-calendar-check me-2"></i>Attendance
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo e(route('student.transcript.index')); ?>" class="btn btn-warning w-100">
                            <i class="fas fa-file-alt me-2"></i>Transcript
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Current Courses -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-book me-2"></i>Current Semester Courses
                </h6>
            </div>
            <div class="card-body">
                <?php
                    $currentCourses = $current_courses ?? collect();
                ?>
                <?php if($currentCourses->count() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Course Code</th>
                                    <th>Course Name</th>
                                    <th>Teacher</th>
                                    <th>Credits</th>
                                    <th>Attendance</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $current_courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($course->code); ?></td>
                                        <td><?php echo e($course->name); ?></td>
                                        <td><?php echo e($course->teacher->user->name); ?></td>
                                        <td><?php echo e($course->credits); ?></td>
                                        <td>
                                            <?php
                                                $attendancePercentage = $attendance_summary[$course->id]['percentage'] ?? 0;
                                            ?>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar <?php echo e($attendancePercentage >= 75 ? 'bg-success' : ($attendancePercentage >= 50 ? 'bg-warning' : 'bg-danger')); ?>" 
                                                     role="progressbar" style="width: <?php echo e($attendancePercentage); ?>%">
                                                    <?php echo e($attendancePercentage); ?>%
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?php echo e(route('student.attendance', ['course_id' => $course->id])); ?>" 
                                                   class="btn btn-outline-info">
                                                    <i class="fas fa-calendar-check"></i>
                                                </a>
                                                <a href="<?php echo e(route('student.results')); ?>" 
                                                   class="btn btn-outline-success">
                                                    <i class="fas fa-chart-line"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">No courses enrolled for current semester.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Recent Results -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-line me-2"></i>Recent Results
                </h6>
            </div>
            <div class="card-body">
                <?php
                    $recentResults = $recent_results ?? collect();
                ?>
                <?php if($recentResults->count() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Course</th>
                                    <th>Teacher</th>
                                    <th>Total Marks</th>
                                    <th>Grade</th>
                                    <th>GPA</th>
                                    <th>Status</th>
                                    <th>Semester</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $recent_results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($result->course->name); ?></td>
                                        <td><?php echo e($result->teacher->user->name); ?></td>
                                        <td><?php echo e($result->total_marks); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo e($result->grade == 'F' ? 'danger' : ($result->grade == 'A+' ? 'success' : 'primary')); ?>">
                                                <?php echo e($result->grade); ?>

                                            </span>
                                        </td>
                                        <td><?php echo e(number_format($result->gpa, 2)); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo e($result->status == 'pass' ? 'success' : 'danger'); ?>">
                                                <?php echo e(ucfirst($result->status)); ?>

                                            </span>
                                        </td>
                                        <td><?php echo e($result->semester); ?> <?php echo e($result->academic_year); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center">
                        <a href="<?php echo e(route('student.results.index')); ?>" class="btn btn-sm btn-primary">
                            View All Results
                        </a>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">No results found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\college_management_system\resources\views/dashboard/student_dashboard.blade.php ENDPATH**/ ?>