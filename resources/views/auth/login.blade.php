@extends('layouts.auth')

@section('auth-subtitle', 'Sign in to your account')

@push('scripts')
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
@endpush

@section('content')
<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label">
            <i class="fas fa-envelope me-2"></i>Email Address
        </label>
        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
               name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
        @error('email')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">
            <i class="fas fa-lock me-2"></i>Password
        </label>
        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
               name="password" required autocomplete="current-password">
        @error('password')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3 form-check">
        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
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
        <a href="{{ route('password.request') }}" class="text-decoration-none">
            <i class="fas fa-key me-1"></i>Forgot your password?
        </a>
    </p>
    <p class="mb-0">
        Don't have an account? 
        <a href="{{ route('register') }}" class="text-decoration-none fw-bold">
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
@endsection
