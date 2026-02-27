@extends('layouts.auth')
@section('title', 'Candidate Login – JobNest')

@section('content')
<div class="auth-card-title">Welcome Back</div>
<p class="auth-card-sub">Sign in to your candidate account</p>

@if($errors->any())
<div class="alert alert-danger mb-3">
    <i class="bi bi-exclamation-circle me-2"></i>{{ $errors->first() }}
</div>
@endif

<form action="{{ route('candidate.login.post') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control" placeholder="you@example.com" value="{{ old('email') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label d-flex justify-content-between">
            Password
            <a href="#" class="auth-link" style="font-size:0.82rem">Forgot password?</a>
        </label>
        <div class="position-relative">
            <input type="password" name="password" class="form-control" placeholder="Enter your password" id="pwdField" required>
            <button type="button" class="position-absolute end-0 top-50 translate-middle-y me-3 border-0 bg-transparent text-muted" onclick="togglePwd()"><i class="bi bi-eye" id="eyeIcon"></i></button>
        </div>
    </div>
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember" style="font-size:0.88rem">Remember me</label>
        </div>
    </div>
    <button type="submit" class="btn btn-primary btn-auth mb-3">Sign In</button>
    <p class="text-center text-muted mb-0" style="font-size:0.88rem">
        Don't have an account? <a href="{{ route('candidate.register') }}" class="auth-link">Create one free</a>
    </p>
</form>

<div class="auth-divider"><span>or sign in with</span></div>

<div class="row g-2 mt-1">
    <div class="col-6">
        <a href="#" class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-2" style="font-size:0.88rem;font-weight:600">
            <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#4285f4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34a853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#fbbc05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#ea4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
            Google
        </a>
    </div>
    <div class="col-6">
        <a href="#" class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-2" style="font-size:0.88rem;font-weight:600">
            <i class="bi bi-linkedin" style="color:#0a66c2"></i> LinkedIn
        </a>
    </div>
</div>

<p class="text-center mt-4 mb-0" style="font-size:0.82rem;color:var(--text-muted)">
    Are you an employer? <a href="{{ route('company.login') }}" class="auth-link">Login here</a>
</p>

@endsection
@push('scripts')
<script>
function togglePwd() {
    const f = document.getElementById('pwdField');
    const i = document.getElementById('eyeIcon');
    f.type = f.type === 'password' ? 'text' : 'password';
    i.className = f.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}
</script>
@endpush
