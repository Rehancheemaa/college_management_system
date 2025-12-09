

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <h1 class="h3 mb-4">
            <i class="fas fa-users me-2"></i>Manage Students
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
                <form method="GET" action="<?php echo e(route('teacher.students.index')); ?>">
                    <div class="row">
                        <div class="col-md-8">
                            <select class="form-select" name="course_id" onchange="this.form.submit()">
                                <option value="">Select a course to view students</option>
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
                                <i class="fas fa-search me-2"></i>View Students
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if($course && $students->count() > 0): ?>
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
                    <strong>Enrolled Students:</strong> <?php echo e($students->count()); ?>

                </p>
            </div>
        </div>
    </div>
</div>

<!-- Students Table -->
<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Enrolled Students</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($student->student_id); ?></td>
                            <td><?php echo e($student->user->name); ?></td>
                            <td><?php echo e($student->user->email); ?></td>
                            <td><?php echo e($student->department->name); ?></td>
                            <td><?php echo e($student->user->phone ?? '-'); ?></td>
                            <td>
                                <span class="badge bg-<?php echo e($student->status == 'active' ? 'success' : 'secondary'); ?>">
                                    <?php echo e(ucfirst($student->status)); ?>

                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-info" onclick="viewStudentDetails(<?php echo e($student->id); ?>)" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="<?php echo e(route('teacher.attendance', ['course_id' => $course->id, 'student_id' => $student->id])); ?>" 
                                       class="btn btn-outline-success" title="View Attendance">
                                        <i class="fas fa-calendar-check"></i>
                                    </a>
                                    <a href="<?php echo e(route('teacher.results', ['course_id' => $course->id, 'student_id' => $student->id])); ?>" 
                                       class="btn btn-outline-warning" title="View Results">
                                        <i class="fas fa-chart-line"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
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
                        <a href="<?php echo e(route('teacher.attendance', ['course_id' => $course->id])); ?>" class="btn btn-success w-100">
                            <i class="fas fa-calendar-check me-2"></i>Mark Attendance
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?php echo e(route('teacher.results', ['course_id' => $course->id])); ?>" class="btn btn-warning w-100">
                            <i class="fas fa-chart-line me-2"></i>Manage Results
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-info w-100" onclick="exportStudentList()">
                            <i class="fas fa-download me-2"></i>Export List
                        </button>
                    </div>
                    <div class="col-md-3 mb-3">
                        <button class="btn btn-primary w-100" onclick="printStudentList()">
                            <i class="fas fa-print me-2"></i>Print List
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php elseif($course && $students->count() == 0): ?>
<!-- No Students Message -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No Students Enrolled</h5>
                <p class="text-muted">No students are currently enrolled in <?php echo e($course->name); ?>.</p>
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
                <p class="text-muted">Please select a course from the dropdown above to view enrolled students.</p>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function viewStudentDetails(studentId) {
    // Implementation for viewing student details
    console.log('View student details:', studentId);
}

function exportStudentList() {
    // Implementation for exporting student list
    console.log('Export student list');
}

function printStudentList() {
    // Implementation for printing student list
    window.print();
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\college_management_system\resources\views/teacher/manage_students.blade.php ENDPATH**/ ?>