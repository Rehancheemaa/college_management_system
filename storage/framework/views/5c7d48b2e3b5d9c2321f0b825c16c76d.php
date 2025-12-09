

<?php $__env->startSection('auth-subtitle', 'Sign in to your account'); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    console.log('Testing')
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Testing')
        const form = document.querySelector('form');
        const submitBtn = form.querySelector('button[type="submit"]');
        
        form.addEventListener('submit', function(e) {
            // Only show loading if form is valid
            console.log('Testing')
            if (form.checkValidity()) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Signing In...';
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<form method="POST" action="<?php echo e(route('login')); ?>">
    <?php echo csrf_field(); ?>

    <div class="mb-3">
        <label for="email" class="form-label">
            <i class="fas fa-envelope me-2"></i>Email Address
        </label>
        <input id="email" type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
               name="email" value="<?php echo e(old('email')); ?>" required autocomplete="email" autofocus>
        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="invalid-feedback">
                <?php echo e($message); ?>

            </div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">
            <i class="fas fa-lock me-2"></i>Password
        </label>
        <input id="password" type="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
               name="password" required autocomplete="current-password">
        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="invalid-feedback">
                <?php echo e($message); ?>

            </div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="mb-3 form-check">
        <input class="form-check-input" type="checkbox" name="remember" id="remember" <?php echo e(old('remember') ? 'checked' : ''); ?>>
        <label class="form-check-label" for="remember">
            Remember Me
        </label>
    </div>

    <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
            <i class="fas fa-sign-in-alt me-2"></i>Sign In
        </button>
    </div>
</form>

<div class="text-center mt-4">
    <p class="mb-2">
        <a href="<?php echo e(route('password.request')); ?>" class="text-decoration-none">
            <i class="fas fa-key me-1"></i>Forgot your password?
        </a>
    </p>
    <p class="mb-0">
        Don't have an account? 
        <a href="<?php echo e(route('register')); ?>" class="text-decoration-none fw-bold">
            Sign up here
        </a>
    </p>
</div>

<!-- <div class="mt-4">
    <div class="row">
        <div class="col-12">
            <h6 class="text-muted text-center mb-3">Demo Accounts</h6>
            <div class="row g-2">
                <div class="col-4">
                    <div class="card border-primary">
                        <div class="card-body text-center p-2">
                            <small class="text-primary fw-bold">Admin</small><br>
                            <small class="text-muted">admin@college.edu</small><br>
                            <small class="text-muted">password</small>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card border-success">
                        <div class="card-body text-center p-2">
                            <small class="text-success fw-bold">Teacher</small><br>
                            <small class="text-muted">john.smith@college.edu</small><br>
                            <small class="text-muted">password</small>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card border-info">
                        <div class="card-body text-center p-2">
                            <small class="text-info fw-bold">Student</small><br>
                            <small class="text-muted">alice.johnson@student.college.edu</small><br>
                            <small class="text-muted">password</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\college_management_system\resources\views/auth/login.blade.php ENDPATH**/ ?>