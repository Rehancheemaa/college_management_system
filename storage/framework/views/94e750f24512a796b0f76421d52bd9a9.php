

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Teacher Dashboard</h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-download fa-sm text-white-50"></i> Generate Report
        </a>
    </div>

    <!-- Content Row -->
    <div class="row">
        <!-- Total Courses Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Courses (Current Semester)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($stats['total_courses'] ?? 0); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Students Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Students</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($stats['total_students'] ?? 0); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Attendance Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pending Attendance (Today)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($stats['pending_attendance'] ?? 0); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Quick Actions</div>
                            <div class="h6 mb-0">
                                <a href="<?php echo e(route('teacher.attendance.mark')); ?>" class="btn btn-sm btn-primary btn-block mb-1">
                                    <i class="fas fa-clipboard-check"></i> Take Attendance
                                </a>
                                <a href="<?php echo e(route('teacher.results.create')); ?>" class="btn btn-sm btn-success btn-block">
                                    <i class="fas fa-tasks"></i> Add Results
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">
        <!-- Assigned Courses -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">My Courses (<?php echo e($currentSemester ?? 'Current'); ?> <?php echo e($currentYear ?? date('Y')); ?>)</h6>
                    <a href="<?php echo e(route('teacher.courses.index')); ?>" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php
                        $assignedCourses = $assignedCourses ?? collect();
                    ?>
                    <?php if($assignedCourses->count() > 0): ?>
                        <div class="list-group">
                            <?php $__currentLoopData = $assignedCourses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(route('teacher.courses.show', $course->id)); ?>" 
                                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?php echo e($course->name); ?></h6>
                                        <small class="text-muted"><?php echo e($course->code); ?> | <?php echo e($course->department->name ?? 'N/A'); ?></small>
                                    </div>
                                    <span class="badge bg-primary rounded-pill"><?php echo e($course->students_count ?? 0); ?> students</span>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-book-open fa-3x text-gray-300 mb-3"></i>
                            <p class="text-muted">No courses assigned for the current semester.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Recent Attendance -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Attendance</h6>
                    <a href="<?php echo e(route('teacher.attendance.index')); ?>" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php
                        $recentAttendance = $recentAttendance ?? collect();
                    ?>
                    <?php if($recentAttendance->count() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Course</th>
                                        <th>Student</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $recentAttendance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><?php echo e($attendance->date->format('M d, Y')); ?></td>
                                            <td><?php echo e($attendance->course->code ?? 'N/A'); ?></td>
                                            <td><?php echo e($attendance->student->user->name ?? 'N/A'); ?></td>
                                            <td>
                                                <span class="badge <?php echo e($attendance->status == 'present' ? 'bg-success' : 'bg-danger'); ?>">
                                                    <?php echo e(ucfirst($attendance->status)); ?>

                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-clipboard-list fa-3x text-gray-300 mb-3"></i>
                            <p class="text-muted">No recent attendance records found.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Results -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Results</h6>
                    <a href="<?php echo e(route('teacher.results.index')); ?>" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php
                        $recentResults = $recentResults ?? collect();
                    ?>
                    <?php if($recentResults->count() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>Student</th>
                                        <th>Total Marks</th>
                                        <th>Grade</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $recentResults; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><?php echo e($result->course->code ?? 'N/A'); ?></td>
                                            <td><?php echo e($result->student->user->name ?? 'N/A'); ?></td>
                                            <td><?php echo e($result->total_marks); ?></td>
                                            <td>
                                                <span class="badge <?php echo e($result->status == 'pass' ? 'bg-success' : 'bg-danger'); ?>">
                                                    <?php echo e($result->grade); ?>

                                                </span>
                                            </td>
                                            <td><?php echo e(ucfirst($result->status)); ?></td>
                                            <td><?php echo e($result->created_at->format('M d, Y')); ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-tasks fa-3x text-gray-300 mb-3"></i>
                            <p class="text-muted">No recent results found.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Any JavaScript specific to the dashboard can go here
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize any necessary JavaScript components
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\college_management_system\resources\views/dashboard/teacher_dashboard.blade.php ENDPATH**/ ?>