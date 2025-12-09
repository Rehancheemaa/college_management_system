<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Teacher Details</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo e(route('admin.teachers.index')); ?>">Teachers</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo e($teacher->user->name); ?></li>
                </ol>
            </nav>
        </div>
        <div class="col-md-4 text-end">
            <a href="<?php echo e(route('admin.teachers.edit', $teacher->id)); ?>" class="btn btn-primary me-2">
                <i class="fas fa-edit me-1"></i> Edit
            </a>
            <a href="<?php echo e(route('admin.teachers.index')); ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Teachers
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <?php if($teacher->user->profile_photo): ?>
                        <img src="<?php echo e(asset('storage/' . $teacher->user->profile_photo)); ?>" 
                             alt="<?php echo e($teacher->user->name); ?>" 
                             class="img-fluid rounded-circle mb-3" 
                             style="width: 150px; height: 150px; object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center mb-3" 
                             style="width: 150px; height: 150px; margin: 0 auto; font-size: 60px;">
                            <?php echo e(substr($teacher->user->name, 0, 1)); ?>

                        </div>
                    <?php endif; ?>
                    <h4 class="mb-1"><?php echo e($teacher->user->name); ?></h4>
                    <p class="text-muted mb-2"><?php echo e(ucfirst(str_replace('_', ' ', $teacher->designation))); ?></p>
                    <p class="mb-2">
                        <span class="badge bg-<?php echo e($teacher->status === 'active' ? 'success' : ($teacher->status === 'on_leave' ? 'warning' : ($teacher->status === 'inactive' ? 'secondary' : 'danger'))); ?>">
                            <?php echo e(ucfirst(str_replace('_', ' ', $teacher->status))); ?>

                        </span>
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Contact Information</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <i class="fas fa-envelope me-2 text-primary"></i>
                        <a href="mailto:<?php echo e($teacher->user->email); ?>"><?php echo e($teacher->user->email); ?></a>
                    </p>
                    <?php if($teacher->user->phone): ?>
                        <p class="mb-2">
                            <i class="fas fa-phone me-2 text-primary"></i>
                            <a href="tel:<?php echo e($teacher->user->phone); ?>"><?php echo e($teacher->user->phone); ?></a>
                        </p>
                    <?php endif; ?>
                    <?php if($teacher->department): ?>
                        <p class="mb-2">
                            <i class="fas fa-building me-2 text-primary"></i>
                            <?php echo e($teacher->department->name); ?> (<?php echo e($teacher->department->code); ?>)
                        </p>
                    <?php endif; ?>
                    <?php if($teacher->joining_date): ?>
                        <p class="mb-0">
                            <i class="fas fa-calendar-alt me-2 text-primary"></i>
                            Joined on <?php echo e(\Carbon\Carbon::parse($teacher->joining_date)->format('M d, Y')); ?>

                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" id="teacherTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" 
                                    data-bs-target="#profile" type="button" role="tab" 
                                    aria-controls="profile" aria-selected="true">
                                Profile
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="courses-tab" data-bs-toggle="tab" 
                                    data-bs-target="#courses" type="button" role="tab" 
                                    aria-controls="courses" aria-selected="false">
                                Assigned Courses
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="teacherTabsContent">
                        <!-- Profile Tab -->
                        <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Personal Information</h5>
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="40%">Employee ID:</th>
                                            <td><?php echo e($teacher->employee_id); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Date of Birth:</th>
                                            <td><?php echo e($teacher->user->date_of_birth ? \Carbon\Carbon::parse($teacher->user->date_of_birth)->format('M d, Y') : 'N/A'); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Gender:</th>
                                            <td><?php echo e(ucfirst($teacher->user->gender ?? 'N/A')); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Designation:</th>
                                            <td><?php echo e(ucfirst(str_replace('_', ' ', $teacher->designation))); ?></td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h5>Professional Information</h5>
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="40%">Qualification:</th>
                                            <td><?php echo e($teacher->qualification ?? 'N/A'); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Joining Date:</th>
                                            <td><?php echo e(\Carbon\Carbon::parse($teacher->joining_date)->format('M d, Y')); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Experience:</th>
                                            <td>
                                                <?php echo e(\Carbon\Carbon::parse($teacher->joining_date)->diffInYears(now())); ?> years
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            <?php if($teacher->user->address): ?>
                                <div class="mt-4">
                                    <h5>Address</h5>
                                    <p class="mb-0"><?php echo e($teacher->user->address); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Courses Tab -->
                        <div class="tab-pane fade" id="courses" role="tabpanel" aria-labelledby="courses-tab">
                            <?php if($teacher->courses && $teacher->courses->count() > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Course Code</th>
                                                <th>Course Name</th>
                                                <th>Credit Hours</th>
                                                <th>Semester</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $teacher->courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td><?php echo e($course->code); ?></td>
                                                    <td>
                                                        <a href="<?php echo e(route('admin.courses.show', $course->id)); ?>">
                                                            <?php echo e($course->name); ?>

                                                        </a>
                                                    </td>
                                                    <td><?php echo e($course->credit_hours); ?></td>
                                                    <td><?php echo e(ucfirst($course->pivot->semester)); ?></td>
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
                                <div class="alert alert-info mb-0">
                                    No courses assigned to this teacher yet.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    // Initialize tabs
    var tabEl = document.querySelector('button[data-bs-toggle="tab"]');
    if (tabEl) {
        tabEl.addEventListener('shown.bs.tab', function (event) {
            event.target // newly activated tab
            event.relatedTarget // previous active tab
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\college_management_system\resources\views/admin/teachers/show.blade.php ENDPATH**/ ?>