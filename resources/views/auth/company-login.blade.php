@extends('layouts.auth')
@section('title', 'Company Login – JobNest')

@section('content')
<div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-2 rounded-3" style="background:var(--primary-xlight);color:var(--primary);font-size:0.8rem;font-weight:700">
    <i class="bi bi-building"></i> Employer Portal
</div>
<div class="auth-card-title">Employer Login</div>
<p class="auth-card-sub">Access your company dashboard and manage your listings</p>

@if($errors->any())
<div class="alert alert-danger mb-3">
    <i class="bi bi-exclamation-circle me-2"></i>{{ $errors->first() }}
</div>
@endif

<form action="{{ route('company.login.post') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Company Email</label>
        <input type="email" name="email" class="form-control" placeholder="hr@yourcompany.com" value="{{ old('email') }}" required>
    </div>
    <div class="mb-4">
        <label class="form-label d-flex justify-content-between">
            Password
            <a href="#" class="auth-link" style="font-size:0.82rem">Forgot password?</a>
        </label>
        <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
    </div>
    <button type="submit" class="btn btn-primary btn-auth mb-3">Sign In to Dashboard</button>
    <p class="text-center text-muted mb-0" style="font-size:0.88rem">
        New employer? <a href="{{ route('company.register') }}" class="auth-link">Register your company</a>
    </p>
</form>

<p class="text-center mt-4 mb-0" style="font-size:0.82rem;color:var(--text-muted)">
    Looking for a job? <a href="{{ route('candidate.login') }}" class="auth-link">Candidate login</a>
</p>
@endsection
