

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <h1 class="h3 mb-4">
            <i class="fas fa-book me-2"></i>My Courses
        </h1>
    </div>
</div>

<!-- Current Semester Courses -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-calendar-alt me-2"></i>Current Semester Courses
                </h6>
            </div>
            <div class="card-body">
                <?php if($current_courses->count() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Course Code</th>
                                    <th>Course Name</th>
                                    <th>Teacher</th>
                                    <th>Department</th>
                                    <th>Credits</th>
                                    <th>Type</th>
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
                                        <td><?php echo e($course->department->name); ?></td>
                                        <td><?php echo e($course->credits); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo e($course->type == 'core' ? 'primary' : ($course->type == 'elective' ? 'success' : 'info')); ?>">
                                                <?php echo e(ucfirst($course->type)); ?>

                                            </span>
                                        </td>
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
                                                   class="btn btn-outline-info" title="View Attendance">
                                                    <i class="fas fa-calendar-check"></i>
                                                </a>
                                                <a href="<?php echo e(route('student.results')); ?>" 
                                                   class="btn btn-outline-success" title="View Results">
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
                    <div class="text-center py-4">
                        <i class="fas fa-book fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No courses enrolled for current semester.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- All Courses History -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-history me-2"></i>All Courses History
                </h6>
            </div>
            <div class="card-body">
                <?php if($all_courses->count() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Course Code</th>
                                    <th>Course Name</th>
                                    <th>Teacher</th>
                                    <th>Department</th>
                                    <th>Credits</th>
                                    <th>Semester</th>
                                    <th>Academic Year</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $all_courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($course->code); ?></td>
                                        <td><?php echo e($course->name); ?></td>
                                        <td><?php echo e($course->teacher->user->name); ?></td>
                                        <td><?php echo e($course->department->name); ?></td>
                                        <td><?php echo e($course->credits); ?></td>
                                        <td><?php echo e($course->pivot->semester); ?></td>
                                        <td><?php echo e($course->pivot->academic_year); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo e($course->pivot->status == 'enrolled' ? 'primary' : ($course->pivot->status == 'completed' ? 'success' : 'secondary')); ?>">
                                                <?php echo e(ucfirst($course->pivot->status)); ?>

                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <?php if($course->pivot->status == 'completed'): ?>
                                                    <a href="<?php echo e(route('student.results')); ?>" 
                                                       class="btn btn-outline-success" title="View Results">
                                                        <i class="fas fa-chart-line"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-history fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No course history found.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\college_management_system\resources\views/student/my_courses.blade.php ENDPATH**/ ?>