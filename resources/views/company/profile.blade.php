@extends('layouts.dashboard')
@section('title', 'Company Profile – JobNest')
@section('page-title', 'Company Profile')

@section('sidebar-nav')
    @include('partials.company-sidebar')
@endsection

@section('content')
<div class="dash-page-header">
    <div>
        <div class="dash-page-title">Company Profile</div>
        <div class="dash-breadcrumb"><a href="{{ route('company.dashboard') }}">Dashboard</a> <span class="mx-1">›</span> Profile</div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="dash-card">
            <form action="{{ route('company.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <h6 class="font-display fw-bold mb-4 pb-3 border-bottom">Company Information</h6>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Company Name *</label>
                        <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror"
                               value="{{ old('company_name', $company->company_name) }}" required>
                        @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Industry</label>
                        <select name="industry" class="form-select">
                            <option value="">Select industry...</option>
                            @foreach(['Technology','Healthcare','Finance','Education','Retail','Manufacturing','Media','Consulting','Other'] as $ind)
                            <option value="{{ $ind }}" {{ old('industry', $company->industry) === $ind ? 'selected' : '' }}>{{ $ind }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Company Size</label>
                        <select name="size" class="form-select">
                            @foreach(['1–10','11–50','51–200','201–500','500+'] as $s)
                            <option {{ old('size', $company->size) === $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Founded Year</label>
                        <input type="number" name="founded_year" class="form-control"
                               value="{{ old('founded_year', $company->founded_year) }}" placeholder="2010">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control"
                               value="{{ old('location', $company->location) }}" placeholder="San Francisco, CA">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Website URL</label>
                        <input type="url" name="website" class="form-control @error('website') is-invalid @enderror"
                               value="{{ old('website', $company->website) }}" placeholder="https://yourcompany.com">
                        @error('website')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Company Description</label>
                        <textarea name="description" class="form-control" rows="5"
                                  placeholder="Tell candidates about your company, culture, and mission...">{{ old('description', $company->description) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Company Logo</label>
                        @if($company->logo)
                        <div class="mb-2">
                            <img src="{{ asset('storage/'.$company->logo) }}" alt="Logo"
                                 style="height:56px;border-radius:10px;border:1px solid var(--border)">
                        </div>
                        @endif
                        <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror"
                               accept="image/jpeg,image/png,image/webp,image/svg+xml">
                        <small class="text-muted">Max 2MB. JPEG, PNG, WebP or SVG.</small>
                        @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-primary px-5">
                            <i class="bi bi-check-circle me-2"></i>Save Profile
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
