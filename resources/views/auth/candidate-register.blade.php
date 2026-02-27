@extends('layouts.auth')
@section('title', 'Candidate Register – JobNest')

@section('content')
<div class="auth-card-title">Create Account</div>
<p class="auth-card-sub">Start your job search journey today — it's free!</p>

@if($errors->any())
<div class="alert alert-danger mb-3">
    <i class="bi bi-exclamation-circle me-2"></i>
    <ul class="mb-0 ps-3">
        @foreach($errors->all() as $error)
        <li style="font-size:0.88rem">{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('candidate.register.post') }}" method="POST">
    @csrf
    <div class="row g-3">
        <div class="col-6">
            <label class="form-label">First Name</label>
            <input type="text" name="first_name" class="form-control" placeholder="John" value="{{ old('first_name') }}" required>
        </div>
        <div class="col-6">
            <label class="form-label">Last Name</label>
            <input type="text" name="last_name" class="form-control" placeholder="Doe" value="{{ old('last_name') }}" required>
        </div>
        <div class="col-12">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="you@example.com" value="{{ old('email') }}" required>
        </div>
        <div class="col-12">
            <label class="form-label">Phone Number</label>
            <input type="tel" name="phone" class="form-control" placeholder="+1 (555) 000-0000" value="{{ old('phone') }}">
        </div>
        <div class="col-12">
            <label class="form-label">Job Category</label>
            <select name="category" class="form-select">
                <option value="">Select your field...</option>
                @foreach(['Technology','Design & Creative','Marketing','Finance','Healthcare','Education','Engineering','Sales'] as $cat)
                <option value="{{ strtolower($cat) }}" {{ old('category')==strtolower($cat)?'selected':'' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Min. 8 characters" required>
        </div>
        <div class="col-12">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" required>
        </div>
        <div class="col-12">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="agree" id="agreeTerms" required>
                <label class="form-check-label" for="agreeTerms" style="font-size:0.85rem">
                    I agree to the <a href="#" class="auth-link">Terms of Service</a> and <a href="#" class="auth-link">Privacy Policy</a>
                </label>
            </div>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary btn-auth">Create Free Account</button>
        </div>
    </div>
</form>

<p class="text-center mt-3 mb-0" style="font-size:0.88rem">
    Already have an account? <a href="{{ route('candidate.login') }}" class="auth-link">Sign in</a>
</p>
<p class="text-center mt-2 mb-0" style="font-size:0.82rem;color:var(--text-muted)">
    Registering as an employer? <a href="{{ route('company.register') }}" class="auth-link">Register here</a>
</p>
@endsection
