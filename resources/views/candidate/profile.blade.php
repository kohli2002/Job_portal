@extends('layouts.dashboard')
@section('title', 'My Profile – JobNest')
@section('page-title', 'My Profile')

@section('sidebar-nav')
    @include('partials.candidate-sidebar')
@endsection

@section('content')
<div class="dash-page-header">
    <div>
        <div class="dash-page-title">My Profile</div>
        <div class="dash-breadcrumb">
            <a href="{{ route('candidate.dashboard') }}">Dashboard</a> <span class="mx-1">›</span> Profile
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Profile Completion Widget --}}
    <div class="col-lg-4">
        @include('partials.profile-completion', ['user' => $user])
    </div>

    {{-- Profile Form --}}
    <div class="col-lg-8">
        <div class="dash-card">
            <h6 class="font-display fw-bold mb-4 pb-3 border-bottom">Personal Information</h6>
            <form action="{{ route('candidate.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                        <small class="text-muted">Email cannot be changed here.</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone', $user->phone) }}" placeholder="+1 (555) 000-0000">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Job Category</label>
                        <select name="category" class="form-select">
                            <option value="">Select category...</option>
                            @foreach(['Technology','Design','Marketing','Finance','Healthcare','Education','Engineering','Sales','Operations','HR','Legal','Other'] as $cat)
                            <option value="{{ $cat }}" {{ old('category', $user->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control"
                               value="{{ old('location', $user->location) }}" placeholder="City, Country">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">LinkedIn URL</label>
                        <input type="url" name="linkedin" class="form-control @error('linkedin') is-invalid @enderror"
                               value="{{ old('linkedin', $user->linkedin) }}" placeholder="https://linkedin.com/in/...">
                        @error('linkedin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Portfolio / Website</label>
                        <input type="url" name="portfolio" class="form-control @error('portfolio') is-invalid @enderror"
                               value="{{ old('portfolio', $user->portfolio) }}" placeholder="https://yourportfolio.com">
                        @error('portfolio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">
                            Skills
                            <small class="text-muted ms-1">(comma-separated, e.g. Laravel, React, MySQL)</small>
                        </label>
                        <input type="text" name="skills" class="form-control"
                               value="{{ old('skills', $user->skills) }}" placeholder="Laravel, React, MySQL, Docker...">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Bio / Summary</label>
                        <textarea name="bio" class="form-control" rows="4"
                                  placeholder="Brief professional summary (max 1000 characters)...">{{ old('bio', $user->bio) }}</textarea>
                    </div>

                    {{-- Avatar --}}
                    <div class="col-md-6">
                        <label class="form-label">Profile Photo</label>
                        @if($user->avatar)
                        <div class="mb-2">
                            <img src="{{ asset('storage/'.$user->avatar) }}" alt="Avatar"
                                 style="width:60px;height:60px;border-radius:50%;object-fit:cover">
                        </div>
                        @endif
                        <input type="file" name="avatar" class="form-control @error('avatar') is-invalid @enderror"
                               accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted">Max 2MB. JPEG, PNG or WebP.</small>
                        @error('avatar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Resume --}}
                    <div class="col-md-6">
                        <label class="form-label">Resume / CV</label>
                        @if($user->resume)
                        <div class="mb-2">
                            <a href="{{ asset('storage/'.$user->resume) }}" target="_blank" class="btn-resume">
                                <i class="bi bi-file-earmark-text"></i>Current Resume
                            </a>
                        </div>
                        @endif
                        <input type="file" name="resume" class="form-control @error('resume') is-invalid @enderror"
                               accept=".pdf,.doc,.docx">
                        <small class="text-muted">Max 5MB. PDF, DOC or DOCX.</small>
                        @error('resume')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-primary px-5">
                            <i class="bi bi-check-circle me-2"></i>Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Change Password --}}
        <div class="dash-card mt-4">
            <h6 class="font-display fw-bold mb-4 pb-3 border-bottom">Change Password</h6>
            <form action="{{ route('candidate.change-password') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">New Password</label>
                        <input type="password" name="password" class="form-control" required minlength="8">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-outline-primary">Update Password</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
