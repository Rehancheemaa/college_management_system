

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <h1 class="h3 mb-4">
            <i class="fas fa-calendar-check me-2"></i>My Attendance
        </h1>
    </div>
</div>

<!-- Filters -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Filter Attendance</h6>
            </div>
            <div class="card-body">
                <form method="GET" action="<?php echo e(route('student.attendance.index')); ?>">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="course_id" class="form-label">Course</label>
                                <select class="form-select" id="course_id" name="course_id">
                                    <option value="">All Courses</option>
                                    <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($course->id); ?>" <?php echo e($courseId == $course->id ? 'selected' : ''); ?>>
                                            <?php echo e($course->name); ?> (<?php echo e($course->code); ?>)
                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="semester" class="form-label">Semester</label>
                                <select class="form-select" id="semester" name="semester">
                                    <option value="">All Semesters</option>
                                    <option value="Fall" <?php echo e($semester == 'Fall' ? 'selected' : ''); ?>>Fall</option>
                                    <option value="Spring" <?php echo e($semester == 'Spring' ? 'selected' : ''); ?>>Spring</option>
                                    <option value="Summer" <?php echo e($semester == 'Summer' ? 'selected' : ''); ?>>Summer</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="academic_year" class="form-label">Academic Year</label>
                                <select class="form-select" id="academic_year" name="academic_year">
                                    <option value="">All Years</option>
                                    <?php for($year = date('Y'); $year >= date('Y') - 5; $year--): ?>
                                        <option value="<?php echo e($year); ?>" <?php echo e($academic_year == $year ? 'selected' : ''); ?>>
                                            <?php echo e($year); ?>

                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search"></i> Filter
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Attendance Summary -->
<?php if($attendance_summary && count($attendance_summary) > 0): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-pie me-2"></i>Attendance Summary
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php $__currentLoopData = $attendance_summary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $summary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-4 mb-3">
                            <div class="card border-left-primary">
                                <div class="card-body">
                                    <h6 class="card-title"><?php echo e($summary['course']->name); ?></h6>
                                    <p class="text-muted small"><?php echo e($summary['course']->code); ?></p>
                                    <div class="progress mb-2" style="height: 20px;">
                                        <div class="progress-bar <?php echo e($summary['percentage'] >= 75 ? 'bg-success' : ($summary['percentage'] >= 50 ? 'bg-warning' : 'bg-danger')); ?>" 
                                             role="progressbar" style="width: <?php echo e($summary['percentage']); ?>%">
                                            <?php echo e($summary['percentage']); ?>%
                                        </div>
                                    </div>
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <small class="text-muted">Present</small>
                                            <div class="fw-bold text-success"><?php echo e($summary['present_classes']); ?></div>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted">Total</small>
                                            <div class="fw-bold"><?php echo e($summary['total_classes']); ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Attendance Records -->
<?php if($attendance && $attendance->count() > 0): ?>
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-list me-2"></i>Attendance Records
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Course</th>
                                <th>Status</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $attendance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($record->date->format('M d, Y')); ?></td>
                                    <td><?php echo e($record->course->name); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo e($record->isPresent() ? 'success' : ($record->isExcused() ? 'warning' : 'danger')); ?>">
                                            <?php echo e(ucfirst($record->status)); ?>

                                        </span>
                                    </td>
                                    <td><?php echo e($record->remarks ?? '-'); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php elseif($courseId): ?>
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body text-center py-5">
                <i class="fas fa-calendar-check fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No Attendance Records</h5>
                <p class="text-muted">No attendance records found for the selected course and period.</p>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body text-center py-5">
                <i class="fas fa-filter fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Select Filters</h5>
                <p class="text-muted">Please select a course and period to view your attendance records.</p>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\college_management_system\resources\views/student/view_attendance.blade.php ENDPATH**/ ?>