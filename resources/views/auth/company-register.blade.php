@extends('layouts.auth')
@section('title', 'Register Company – JobNest')

@section('content')
<div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-2 rounded-3" style="background:var(--primary-xlight);color:var(--primary);font-size:0.8rem;font-weight:700">
    <i class="bi bi-building-add"></i> Employer Portal
</div>
<div class="auth-card-title">Register Your Company</div>
<p class="auth-card-sub">Start hiring top talent within minutes</p>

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

<form action="{{ route('company.register.post') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label">Company Name</label>
            <input type="text" name="company_name" class="form-control" placeholder="Acme Corporation" value="{{ old('company_name') }}" required>
        </div>
        <div class="col-12">
            <label class="form-label">Industry</label>
            <select name="industry" class="form-select">
                <option value="">Select industry...</option>
                @foreach(['Technology','Healthcare','Finance','Education','Retail','Manufacturing','Media','Consulting','Other'] as $ind)
                <option value="{{ strtolower($ind) }}" {{ old('industry')==strtolower($ind)?'selected':'' }}>{{ $ind }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6">
            <label class="form-label">Company Size</label>
            <select name="size" class="form-select">
                <option>1–10</option>
                <option>11–50</option>
                <option>51–200</option>
                <option>201–500</option>
                <option>500+</option>
            </select>
        </div>
        <div class="col-6">
            <label class="form-label">Founded Year</label>
            <input type="number" name="founded_year" class="form-control" placeholder="2020" value="{{ old('founded_year') }}">
        </div>
        <div class="col-12">
            <label class="form-label">Website URL</label>
            <input type="url" name="website" class="form-control" placeholder="https://yourcompany.com" value="{{ old('website') }}">
        </div>
        <div class="col-12">
            <label class="form-label">HR Contact Name</label>
            <input type="text" name="name" class="form-control" placeholder="Jane Smith" value="{{ old('name') }}" required>
        </div>
        <div class="col-12">
            <label class="form-label">Work Email</label>
            <input type="email" name="email" class="form-control" placeholder="hr@yourcompany.com" value="{{ old('email') }}" required>
        </div>
        <div class="col-12">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Min. 8 characters" required>
        </div>
        <div class="col-12">
            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm password" required>
        </div>
        <div class="col-12">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="agree" id="agreeTerms" required>
                <label class="form-check-label" for="agreeTerms" style="font-size:0.85rem">
                    I agree to the <a href="#" class="auth-link">Terms</a> and <a href="#" class="auth-link">Privacy Policy</a>
                </label>
            </div>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary btn-auth">Register Company</button>
        </div>
    </div>
</form>

<p class="text-center mt-3 mb-0" style="font-size:0.88rem">
    Already registered? <a href="{{ route('company.login') }}" class="auth-link">Sign in</a>
</p>
@endsection
