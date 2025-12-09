

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">
                <i class="fas fa-file-alt me-2"></i>Academic Transcript
            </h1>
            <div>
                <button class="btn btn-primary" onclick="window.print()">
                    <i class="fas fa-print me-2"></i>Print Transcript
                </button>
                <button class="btn btn-success" onclick="exportTranscript()">
                    <i class="fas fa-download me-2"></i>Export PDF
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Student Information -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Student Information</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Name:</strong></td>
                                <td><?php echo e(auth()->user()->name); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Student ID:</strong></td>
                                <td><?php echo e(auth()->user()->student->student_id); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td><?php echo e(auth()->user()->email); ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Department:</strong></td>
                                <td><?php echo e(auth()->user()->student->department->name); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Admission Date:</strong></td>
                                <td><?php echo e(auth()->user()->student->admission_date->format('M d, Y')); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    <span class="badge bg-<?php echo e(auth()->user()->student->status == 'active' ? 'success' : 'secondary'); ?>">
                                        <?php echo e(ucfirst(auth()->user()->student->status)); ?>

                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Overall Statistics -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Academic Summary</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3">
                        <div class="card border-left-primary">
                            <div class="card-body">
                                <h6 class="text-primary">Current CGPA</h6>
                                <h3 class="text-primary"><?php echo e(number_format($overall_stats['cgpa'], 2)); ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-left-success">
                            <div class="card-body">
                                <h6 class="text-success">Total Credits</h6>
                                <h3 class="text-success"><?php echo e($overall_stats['total_credits']); ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-left-info">
                            <div class="card-body">
                                <h6 class="text-info">Total Courses</h6>
                                <h3 class="text-info"><?php echo e($overall_stats['total_courses']); ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-left-warning">
                            <div class="card-body">
                                <h6 class="text-warning">Passed Courses</h6>
                                <h3 class="text-warning"><?php echo e($overall_stats['passed_courses']); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Results by Academic Year and Semester -->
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
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Course Code</th>
                                            <th>Course Name</th>
                                            <th>Credits</th>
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
                                                <td><?php echo e($result->course->credits); ?></td>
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
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                    <tfoot>
                                        <tr class="table-active">
                                            <td colspan="3"><strong>Semester GPA</strong></td>
                                            <td colspan="3">
                                                <strong><?php echo e(number_format($semesterResults->avg('gpa'), 2)); ?></strong>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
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
                <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No Academic Records</h5>
                <p class="text-muted">No academic records found. Your transcript will be available once you complete courses.</p>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Transcript Footer -->
<?php if($results->count() > 0): ?>
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body text-center">
                <p class="text-muted mb-0">
                    <strong>Grading Scale:</strong> A+ (4.0), A (3.7), A- (3.3), B+ (3.0), B (2.7), B- (2.3), C+ (2.0), C (1.7), C- (1.3), D (1.0), F (0.0)
                </p>
                <p class="text-muted mb-0">
                    <strong>Minimum Passing Grade:</strong> D (1.0) | <strong>Minimum CGPA for Graduation:</strong> 2.0
                </p>
                <hr>
                <p class="text-muted small">
                    This transcript is generated on <?php echo e(now()->format('F d, Y')); ?> and is an official record of academic performance.
                </p>
            </div>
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
        page-break-inside: avoid;
    }
    
    .table {
        font-size: 12px;
    }
    
    .page-break {
        page-break-before: always;
    }
    
    body {
        font-size: 12px;
    }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function exportTranscript() {
    // Implementation for exporting transcript as PDF
    console.log('Export transcript as PDF');
    // You can integrate with libraries like jsPDF or send a request to generate PDF on server
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\college_management_system\resources\views/student/academic_transcript.blade.php ENDPATH**/ ?>