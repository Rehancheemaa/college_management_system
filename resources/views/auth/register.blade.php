@extends('layouts.auth')

@section('auth-subtitle', 'Create your account')

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        const submitBtn = form.querySelector('button[type="submit"]');
        
        form.addEventListener('submit', function(e) {
            // Only show loading if form is valid
            if (form.checkValidity()) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Creating Account...';
            }
        });
    });
</script>
@endpush

@section('content')
<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label">
            <i class="fas fa-user me-2"></i>Full Name
        </label>
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" 
               name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
        @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">
            <i class="fas fa-envelope me-2"></i>Email Address
        </label>
        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
               name="email" value="{{ old('email') }}" required autocomplete="email">
        @error('email')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="role" class="form-label">
            <i class="fas fa-user-tag me-2"></i>Role
        </label>
        <select id="role" class="form-select @error('role') is-invalid @enderror" name="role" required>
            <option value="">Select your role</option>
            <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
            <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>Teacher</option>
            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator</option>
        </select>
        @error('role')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label">
            <i class="fas fa-phone me-2"></i>Phone Number
        </label>
        <input id="phone" type="tel" class="form-control @error('phone') is-invalid @enderror" 
               name="phone" value="{{ old('phone') }}" autocomplete="tel">
        @error('phone')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="date_of_birth" class="form-label">
                    <i class="fas fa-calendar me-2"></i>Date of Birth
                </label>
                <input id="date_of_birth" type="date" class="form-control @error('date_of_birth') is-invalid @enderror" 
                       name="date_of_birth" value="{{ old('date_of_birth') }}">
                @error('date_of_birth')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="gender" class="form-label">
                    <i class="fas fa-venus-mars me-2"></i>Gender
                </label>
                <select id="gender" class="form-select @error('gender') is-invalid @enderror" name="gender">
                    <option value="">Select gender</option>
                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                    <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('gender')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>
    </div>

    <div class="mb-3">
        <label for="address" class="form-label">
            <i class="fas fa-map-marker-alt me-2"></i>Address
        </label>
        <textarea id="address" class="form-control @error('address') is-invalid @enderror" 
                  name="address" rows="2">{{ old('address') }}</textarea>
        @error('address')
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
               name="password" required autocomplete="new-password">
        @error('password')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password-confirm" class="form-label">
            <i class="fas fa-lock me-2"></i>Confirm Password
        </label>
        <input id="password-confirm" type="password" class="form-control" 
               name="password_confirmation" required autocomplete="new-password">
    </div>

    <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
            <i class="fas fa-user-plus me-2"></i>Create Account
        </button>
    </div>
</form>

<div class="text-center mt-4">
    <p class="mb-0">
        Already have an account? 
        <a href="{{ route('login') }}" class="text-decoration-none fw-bold">
            Sign in here
        </a>
    </p>
</div>
@endsection
