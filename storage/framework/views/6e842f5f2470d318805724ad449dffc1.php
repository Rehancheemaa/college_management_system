

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <h1 class="h3 mb-4">
            <i class="fas fa-chart-line me-2"></i>My Results
        </h1>
    </div>
</div>

<!-- CGPA Summary -->
<?php if($cgpa_history->count() > 0): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-graduation-cap me-2"></i>CGPA History
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Academic Year</th>
                                <th>Semester</th>
                                <th>Average GPA</th>
                                <th>Total Courses</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $cgpa_history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cgpa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($cgpa->academic_year); ?></td>
                                    <td><?php echo e($cgpa->semester); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo e($cgpa->avg_gpa >= 3.5 ? 'success' : ($cgpa->avg_gpa >= 3.0 ? 'warning' : 'danger')); ?>">
                                            <?php echo e(number_format($cgpa->avg_gpa, 2)); ?>

                                        </span>
                                    </td>
                                    <td><?php echo e($cgpa->total_courses); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Results by Semester -->
<?php if($results->count() > 0): ?>
    <?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $academicYear => $yearResults): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $__currentLoopData = $yearResults; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $semester => $semesterResults): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-calendar me-2"></i><?php echo e($semester); ?> <?php echo e($academicYear); ?>

                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Course Code</th>
                                            <th>Course Name</th>
                                            <th>Teacher</th>
                                            <th>Midterm</th>
                                            <th>Final</th>
                                            <th>Assignment</th>
                                            <th>Quiz</th>
                                            <th>Total</th>
                                            <th>Grade</th>
                                            <th>GPA</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $semesterResults; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td><?php echo e($result->course->code); ?></td>
                                                <td><?php echo e($result->course->name); ?></td>
                                                <td><?php echo e($result->teacher->user->name); ?></td>
                                                <td><?php echo e($result->midterm_marks ?? '-'); ?></td>
                                                <td><?php echo e($result->final_marks ?? '-'); ?></td>
                                                <td><?php echo e($result->assignment_marks ?? '-'); ?></td>
                                                <td><?php echo e($result->quiz_marks ?? '-'); ?></td>
                                                <td>
                                                    <strong><?php echo e($result->total_marks); ?></strong>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php echo e($result->grade == 'F' ? 'danger' : ($result->grade == 'A+' ? 'success' : 'primary')); ?>">
                                                        <?php echo e($result->grade); ?>

                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php echo e($result->gpa >= 3.5 ? 'success' : ($result->gpa >= 3.0 ? 'warning' : 'danger')); ?>">
                                                        <?php echo e(number_format($result->gpa, 2)); ?>

                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php echo e($result->status == 'pass' ? 'success' : 'danger'); ?>">
                                                        <?php echo e(ucfirst($result->status)); ?>

                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Semester Summary -->
                            <div class="row mt-3">
                                <div class="col-md-4">
                                    <div class="card border-left-primary">
                                        <div class="card-body text-center">
                                            <h6 class="text-primary">Semester GPA</h6>
                                            <h4 class="text-primary">
                                                <?php echo e(number_format($semesterResults->avg('gpa'), 2)); ?>

                                            </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card border-left-success">
                                        <div class="card-body text-center">
                                            <h6 class="text-success">Total Credits</h6>
                                            <h4 class="text-success">
                                                <?php echo e($semesterResults->sum(function($result) { return $result->course->credits; })); ?>

                                            </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card border-left-info">
                                        <div class="card-body text-center">
                                            <h6 class="text-info">Passed Courses</h6>
                                            <h4 class="text-info">
                                                <?php echo e($semesterResults->where('status', 'pass')->count()); ?>/<?php echo e($semesterResults->count()); ?>

                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php else: ?>
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body text-center py-5">
                    <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Results Found</h5>
                    <p class="text-muted">Your results will appear here once they are published by your teachers.</p>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Print Button -->
<?php if($results->count() > 0): ?>
<div class="row">
    <div class="col-12">
        <div class="text-center">
            <button class="btn btn-primary" onclick="window.print()">
                <i class="fas fa-print me-2"></i>Print Results
            </button>
        </div>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
@media print {
    .navbar, .btn, .card-header {
        display: none !important;
    }
    
    .card {
        border: 1px solid #dee2e6 !important;
        box-shadow: none !important;
    }
    
    .table {
        font-size: 12px;
    }
}
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\college_management_system\resources\views/student/view_results.blade.php ENDPATH**/ ?>