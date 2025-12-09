

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <h1 class="h3 mb-4">
            <i class="fas fa-calendar-check me-2"></i>View Attendance
        </h1>
    </div>
</div>

<!-- Course Selection -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Select Course</h6>
            </div>
            <div class="card-body">
                <form method="GET" action="<?php echo e(route('teacher.attendance.index')); ?>">
                    <div class="row">
                        <div class="col-md-8">
                            <select class="form-select" name="course_id" onchange="this.form.submit()">
                                <option value="">Select a course to view attendance</option>
                                <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $courseOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($courseOption->id); ?>" 
                                            <?php echo e($courseId == $courseOption->id ? 'selected' : ''); ?>>
                                        <?php echo e($courseOption->name); ?> (<?php echo e($courseOption->code); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-2"></i>View Attendance
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if($course && $attendance->count() > 0): ?>
<!-- Course Information -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-left-primary">
            <div class="card-body">
                <h5 class="text-primary"><?php echo e($course->name); ?> (<?php echo e($course->code); ?>)</h5>
                <p class="text-muted mb-0">
                    <strong>Department:</strong> <?php echo e($course->department->name); ?> | 
                    <strong>Credits:</strong> <?php echo e($course->credits); ?> | 
                    <strong>Semester:</strong> <?php echo e($course->semester); ?> | 
                    <strong>Total Records:</strong> <?php echo e($attendance->total()); ?>

                </p>
            </div>
        </div>
    </div>
</div>

<!-- Attendance Records -->
<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Attendance Records</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Student</th>
                        <th>Student ID</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $attendance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($record->date->format('M d, Y')); ?></td>
                            <td><?php echo e($record->student->user->name); ?></td>
                            <td><?php echo e($record->student->student_id); ?></td>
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
        
        <?php if($attendance->hasPages()): ?>
            <div class="d-flex justify-content-center">
                <?php echo e($attendance->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo e(route('teacher.attendance', ['course_id' => $course->id, 'action' => 'mark'])); ?>" 
                           class="btn btn-success w-100">
                            <i class="fas fa-plus me-2"></i>Mark New Attendance
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-info w-100" onclick="exportAttendance()">
                            <i class="fas fa-download me-2"></i>Export Records
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-primary w-100" onclick="printAttendance()">
                            <i class="fas fa-print me-2"></i>Print Records
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo e(route('teacher.students', ['course_id' => $course->id])); ?>" 
                           class="btn btn-warning w-100">
                            <i class="fas fa-users me-2"></i>View Students
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php elseif($course && $attendance->count() == 0): ?>
<!-- No Attendance Records -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body text-center py-5">
                <i class="fas fa-calendar-check fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No Attendance Records</h5>
                <p class="text-muted">No attendance records found for <?php echo e($course->name); ?>.</p>
                <a href="<?php echo e(route('teacher.attendance', ['course_id' => $course->id, 'action' => 'mark'])); ?>" 
                   class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Mark Attendance
                </a>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
<!-- Select Course Message -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body text-center py-5">
                <i class="fas fa-book fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Select a Course</h5>
                <p class="text-muted">Please select a course from the dropdown above to view attendance records.</p>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function exportAttendance() {
    // Implementation for exporting attendance records
    console.log('Export attendance records');
}

function printAttendance() {
    window.print();
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\college_management_system\resources\views/teacher/view_attendance.blade.php ENDPATH**/ ?>