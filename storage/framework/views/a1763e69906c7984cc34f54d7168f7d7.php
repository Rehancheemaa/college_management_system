<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Department Details</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.departments.index')); ?>">Departments</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo e($department->name); ?></li>
                </ol>
            </nav>
        </div>
        <div class="col-md-4 text-end">
            <a href="<?php echo e(route('admin.departments.edit', $department->id)); ?>" class="btn btn-primary me-2">
                <i class="fas fa-edit me-1"></i> Edit
            </a>
            <a href="<?php echo e(route('admin.departments.index')); ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Departments
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mb-3" 
                         style="width: 150px; height: 150px; margin: 0 auto; font-size: 60px;">
                        <?php echo e(substr($department->name, 0, 1)); ?>

                    </div>
                    <h4 class="mb-1"><?php echo e($department->name); ?></h4>
                    <p class="text-muted mb-2"><?php echo e($department->code); ?></p>
                    <p class="mb-2">
                        <span class="badge bg-<?php echo e($department->is_active ? 'success' : 'danger'); ?>">
                            <?php echo e($department->is_active ? 'Active' : 'Inactive'); ?>

                        </span>
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Department Information</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <i class="fas fa-hashtag me-2 text-primary"></i>
                        <strong>Code:</strong> <?php echo e($department->code); ?>

                    </p>
                    <p class="mb-2">
                        <i class="fas fa-calendar me-2 text-primary"></i>
                        <strong>Established:</strong> 
                        <?php echo e($department->established_date ? \Carbon\Carbon::parse($department->established_date)->format('M d, Y') : 'N/A'); ?>

                    </p>
                    <?php if($department->head && $department->head->user): ?>
                    <p class="mb-2">
                        <i class="fas fa-user-tie me-2 text-primary"></i>
                        <strong>Head of Department:</strong> 
                        <?php echo e($department->head->user->name); ?>

                    </p>
                    <?php endif; ?>
                    <p class="mb-2">
                        <i class="fas fa-phone me-2 text-primary"></i>
                        <strong>Contact Phone:</strong> 
                        <?php echo e($department->contact_phone ?? 'N/A'); ?>

                    </p>
                    <p class="mb-0">
                        <i class="fas fa-envelope me-2 text-primary"></i>
                        <strong>Email:</strong> 
                        <?php echo e($department->contact_email ?? 'N/A'); ?>

                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" id="departmentTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" 
                                    data-bs-target="#overview" type="button" role="tab" 
                                    aria-controls="overview" aria-selected="true">
                                Overview
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="teachers-tab" data-bs-toggle="tab" 
                                    data-bs-target="#teachers" type="button" role="tab" 
                                    aria-controls="teachers" aria-selected="false">
                                Teachers (<?php echo e($department->teachers->count()); ?>)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="students-tab" data-bs-toggle="tab" 
                                    data-bs-target="#students" type="button" role="tab" 
                                    aria-controls="students" aria-selected="false">
                                Students (<?php echo e($department->students->count()); ?>)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="courses-tab" data-bs-toggle="tab" 
                                    data-bs-target="#courses" type="button" role="tab" 
                                    aria-controls="courses" aria-selected="false">
                                Courses (<?php echo e($department->courses->count()); ?>)
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="departmentTabsContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                            <h5>About <?php echo e($department->name); ?></h5>
                            <p class="text-muted">
                                <?php echo e($department->description ?? 'No description available.'); ?>

                            </p>
                            
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="card bg-light mb-3">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="text-muted mb-0">Total Teachers</h6>
                                                    <h3 class="mb-0"><?php echo e($department->teachers->count()); ?></h3>
                                                </div>
                                                <div class="bg-primary bg-opacity-10 p-3 rounded">
                                                    <i class="fas fa-chalkboard-teacher text-primary"></i>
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
                                                    <h6 class="text-muted mb-0">Total Students</h6>
                                                    <h3 class="mb-0"><?php echo e($department->students->count()); ?></h3>
                                                </div>
                                                <div class="bg-success bg-opacity-10 p-3 rounded">
                                                    <i class="fas fa-user-graduate text-success"></i>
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
                                                    <h6 class="text-muted mb-0">Total Courses</h6>
                                                    <h3 class="mb-0"><?php echo e($department->courses->count()); ?></h3>
                                                </div>
                                                <div class="bg-info bg-opacity-10 p-3 rounded">
                                                    <i class="fas fa-book text-info"></i>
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
                                                        <span class="badge bg-<?php echo e($department->is_active ? 'success' : 'danger'); ?>">
                                                            <?php echo e($department->is_active ? 'Active' : 'Inactive'); ?>

                                                        </span>
                                                    </h3>
                                                </div>
                                                <div class="bg-<?php echo e($department->is_active ? 'success' : 'danger'); ?> bg-opacity-10 p-3 rounded">
                                                    <i class="fas <?php echo e($department->is_active ? 'fa-check-circle text-success' : 'fa-times-circle text-danger'); ?>"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Teachers Tab -->
                        <div class="tab-pane fade" id="teachers" role="tabpanel" aria-labelledby="teachers-tab">
                            <?php if($department->teachers->count() > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $department->teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td><?php echo e($loop->iteration); ?></td>
                                                    <td>
                                                        <a href="<?php echo e(route('admin.teachers.show', $teacher->id)); ?>">
                                                            <?php echo e($teacher->user->name); ?>

                                                        </a>
                                                    </td>
                                                    <td><?php echo e($teacher->user->email); ?></td>
                                                    <td><?php echo e($teacher->user->phone ?? 'N/A'); ?></td>
                                                    <td>
                                                        <span class="badge bg-<?php echo e($teacher->status === 'active' ? 'success' : 'danger'); ?>">
                                                            <?php echo e(ucfirst($teacher->status)); ?>

                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    No teachers found in this department.
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Students Tab -->
                        <div class="tab-pane fade" id="students" role="tabpanel" aria-labelledby="students-tab">
                            <?php if($department->students->count() > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Student ID</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Admission Date</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $department->students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td><?php echo e($loop->iteration); ?></td>
                                                    <td><?php echo e($student->student_id); ?></td>
                                                    <td>
                                                        <a href="<?php echo e(route('admin.students.show', $student->id)); ?>">
                                                            <?php echo e($student->user->name); ?>

                                                        </a>
                                                    </td>
                                                    <td><?php echo e($student->user->email); ?></td>
                                                    <td><?php echo e(\Carbon\Carbon::parse($student->admission_date)->format('M d, Y')); ?></td>
                                                    <td>
                                                        <span class="badge bg-<?php echo e($student->status === 'active' ? 'success' : 'danger'); ?>">
                                                            <?php echo e(ucfirst($student->status)); ?>

                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    No students found in this department.
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Courses Tab -->
                        <div class="tab-pane fade" id="courses" role="tabpanel" aria-labelledby="courses-tab">
                            <?php if($department->courses->count() > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Course Code</th>
                                                <th>Course Name</th>
                                                <th>Credits</th>
                                                <th>Teacher</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $department->courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td><?php echo e($loop->iteration); ?></td>
                                                    <td><?php echo e($course->code); ?></td>
                                                    <td><?php echo e($course->name); ?></td>
                                                    <td><?php echo e($course->credits); ?></td>
                                                    <td>
                                                        <?php if($course->teacher): ?>
                                                            <a href="<?php echo e(route('admin.teachers.show', $course->teacher->id)); ?>">
                                                                <?php echo e($course->teacher->user->name); ?>

                                                            </a>
                                                        <?php else: ?>
                                                            N/A
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-<?php echo e($course->is_active ? 'success' : 'secondary'); ?>">
                                                            <?php echo e($course->is_active ? 'Active' : 'Inactive'); ?>

                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    No courses found in this department.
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

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\college_management_system\resources\views/admin/department_details.blade.php ENDPATH**/ ?>