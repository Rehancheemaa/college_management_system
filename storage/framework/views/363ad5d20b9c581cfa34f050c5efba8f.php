<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'College Management System')); ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/style.css')); ?>" rel="stylesheet">
</head>
<body class="font-sans antialiased">
    <div id="app">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand" href="<?php echo e(auth()->check() && auth()->user()->isTeacher() ? route('teacher.dashboard') : route('dashboard')); ?>">
                    <i class="fas fa-graduation-cap me-2"></i>
                    <?php echo e(config('app.name')); ?>

                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <?php if(auth()->guard()->check()): ?>
                            <?php if(auth()->user()->isAdmin()): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('admin.students.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.students.index')); ?>">
                                        <i class="fas fa-users me-1"></i> Students
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('admin.teachers.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.teachers.index')); ?>">
                                        <i class="fas fa-chalkboard-teacher me-1"></i> Teachers
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('admin.courses.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.courses.index')); ?>">
                                        <i class="fas fa-book me-1"></i> Courses
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('admin.departments.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.departments.index')); ?>">
                                        <i class="fas fa-building me-1"></i> Departments
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('admin.results.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.results.index')); ?>">
                                        <i class="fas fa-chart-line me-1"></i> Results
                                    </a>
                                </li>
                            <?php elseif(auth()->user()->isTeacher()): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('teacher.courses.*') ? 'active' : ''); ?>" href="<?php echo e(route('teacher.courses.index')); ?>">
                                        <i class="fas fa-book me-1"></i> My Courses
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('teacher.students.*') ? 'active' : ''); ?>" href="<?php echo e(route('teacher.students.index')); ?>">
                                        <i class="fas fa-users me-1"></i> Students
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('teacher.attendance.*') ? 'active' : ''); ?>" href="<?php echo e(route('teacher.attendance.index')); ?>">
                                        <i class="fas fa-calendar-check me-1"></i> Attendance
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('teacher.results.*') ? 'active' : ''); ?>" href="<?php echo e(route('teacher.results.index')); ?>">
                                        <i class="fas fa-chart-line me-1"></i> Results
                                    </a>
                                </li>
                            <?php elseif(auth()->user()->isStudent()): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('student.courses.*') ? 'active' : ''); ?>" href="<?php echo e(route('student.courses.index')); ?>">
                                        <i class="fas fa-book me-1"></i> My Courses
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('student.results.*') ? 'active' : ''); ?>" href="<?php echo e(route('student.results.index')); ?>">
                                        <i class="fas fa-chart-line me-1"></i> Results
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo e(request()->routeIs('student.attendance.*') ? 'active' : ''); ?>" href="<?php echo e(route('student.attendance.index')); ?>">
                                        <i class="fas fa-calendar-check me-1"></i> Attendance
                                    </a>
                                </li>
                            <?php endif; ?>
                        <?php endif; ?>
                    </ul>

                    <ul class="navbar-nav">
                        <?php if(auth()->guard()->check()): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user me-1"></i> <?php echo e(auth()->user()->name); ?>

                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?php echo e(route('profile.show')); ?>">
                                        <i class="fas fa-user me-2"></i> Profile
                                    </a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="dropdown-item">
                                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo e(route('login')); ?>">Login</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo e(route('register')); ?>">Register</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="py-4">
            <div class="container">
                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo e(session('error')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(session('warning')): ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <?php echo e(session('warning')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo e(asset('js/app.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\college_management_system\resources\views/layouts/app.blade.php ENDPATH**/ ?>