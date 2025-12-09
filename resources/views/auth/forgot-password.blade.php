@extends('layouts.auth')

@section('auth-subtitle', 'Reset your password')

@section('content')
<form method="POST" action="{{ route('forgot-password') }}">
    @csrf

    <div class="mb-4">
        <p class="text-muted">
            Enter your email address and we'll send you a link to reset your password.
        </p>
    </div>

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

    <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-paper-plane me-2"></i>Send Reset Link
        </button>
    </div>
</form>

<div class="text-center mt-4">
    <p class="mb-0">
        Remember your password? 
        <a href="{{ route('login') }}" class="text-decoration-none fw-bold">
            Sign in here
        </a>
    </p>
</div>
@endsection
