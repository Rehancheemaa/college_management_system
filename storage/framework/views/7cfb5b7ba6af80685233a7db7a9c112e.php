

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <h1 class="h3 mb-4">
            <i class="fas fa-book me-2"></i>My Assigned Courses
        </h1>
    </div>
</div>

<!-- Courses Table -->
<div class="card shadow">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Assigned Courses</h6>
    </div>
    <div class="card-body">
        <?php if($courses->count() > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Course Code</th>
                            <th>Course Name</th>
                            <th>Department</th>
                            <th>Credits</th>
                            <th>Semester</th>
                            <th>Type</th>
                            <th>Enrolled Students</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($course->code); ?></td>
                                <td><?php echo e($course->name); ?></td>
                                <td><?php echo e($course->department->name); ?></td>
                                <td><?php echo e($course->credits); ?></td>
                                <td><?php echo e($course->semester); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo e($course->type == 'core' ? 'primary' : ($course->type == 'elective' ? 'success' : 'info')); ?>">
                                        <?php echo e(ucfirst($course->type)); ?>

                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?php echo e($course->students->count()); ?> students</span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?php echo e(route('teacher.students', ['course_id' => $course->id])); ?>" 
                                           class="btn btn-outline-primary" title="Manage Students">
                                            <i class="fas fa-users"></i>
                                        </a>
                                        <a href="<?php echo e(route('teacher.attendance', ['course_id' => $course->id])); ?>" 
                                           class="btn btn-outline-success" title="Mark Attendance">
                                            <i class="fas fa-calendar-check"></i>
                                        </a>
                                        <a href="<?php echo e(route('teacher.results', ['course_id' => $course->id])); ?>" 
                                           class="btn btn-outline-warning" title="Manage Results">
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
            <div class="text-center py-5">
                <i class="fas fa-book fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No Courses Assigned</h5>
                <p class="text-muted">You don't have any courses assigned to you yet. Contact the admin for course assignments.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\college_management_system\resources\views/teacher/assigned_courses.blade.php ENDPATH**/ ?>