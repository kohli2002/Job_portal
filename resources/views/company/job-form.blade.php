@extends('layouts.dashboard')
@section('title', (isset($job) ? 'Edit' : 'Post') . ' Job – JobNest')
@section('page-title', isset($job) ? 'Edit Job' : 'Post New Job')

@section('sidebar-nav')
    @include('partials.company-sidebar')
@endsection

@section('content')

<div class="dash-page-header">
    <div>
        <div class="dash-page-title">{{ isset($job) ? 'Edit Job' : 'Post New Job' }}</div>
        <div class="dash-breadcrumb">
            <a href="{{ route('company.dashboard') }}">Dashboard</a>
            <span class="mx-1">›</span>
            <a href="{{ route('company.jobs-list') }}">Jobs</a>
            <span class="mx-1">›</span>
            {{ isset($job) ? 'Edit' : 'New Job' }}
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="dash-card">
            <form action="{{ isset($job) ? route('company.jobs.update', $job->id) : route('company.jobs.store') }}"
                  method="POST">
                @csrf
                @if(isset($job)) @method('PUT') @endif

                {{-- ── Validation Error Summary ──────────────────────────────── --}}
                @if($errors->any())
                <div class="alert alert-danger mb-4">
                    <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle me-2"></i>Please fix the following errors:</div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li style="font-size:.88rem">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <h6 class="font-display fw-bold mb-4 pb-3 border-bottom">Basic Information</h6>

                <div class="row g-4 mb-4">

                    {{-- Title --}}
                    <div class="col-12">
                        <label class="form-label">Job Title <span class="text-danger">*</span></label>
                        <input type="text" name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               placeholder="e.g. Senior Full-Stack Engineer"
                               value="{{ old('title', $job->title ?? '') }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Category --}}
                    <div class="col-md-6">
                        <label class="form-label">Job Category <span class="text-danger">*</span></label>
                        <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                            <option value="">Select category...</option>
                            @foreach(['Technology','Design','Marketing','Finance','Healthcare','Education','Engineering','Sales','Operations','HR','Legal','Other'] as $cat)
                            <option value="{{ $cat }}"
                                {{ old('category', $job->category ?? '') === $cat ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                            @endforeach
                        </select>
                        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Type --}}
                    <div class="col-md-6">
                        <label class="form-label">Job Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                            <option value="">Select type...</option>
                            @foreach(['Full-time','Part-time','Contract','Freelance','Internship','Remote'] as $t)
                            <option value="{{ $t }}"
                                {{ old('type', $job->type ?? '') === $t ? 'selected' : '' }}>
                                {{ $t }}
                            </option>
                            @endforeach
                        </select>
                        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Location --}}
                    <div class="col-md-6">
                        <label class="form-label">Location <span class="text-danger">*</span></label>
                        <input type="text" name="location"
                               class="form-control @error('location') is-invalid @enderror"
                               placeholder="e.g. New York, NY or Remote"
                               value="{{ old('location', $job->location ?? '') }}" required>
                        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Experience --}}
                    <div class="col-md-6">
                        <label class="form-label">Experience Level</label>
                        <select name="experience" class="form-select">
                            <option value="">Select level...</option>
                            @foreach(['Entry Level (0-2 years)','Mid Level (2-5 years)','Senior Level (5+ years)','Executive (10+ years)'] as $exp)
                            <option value="{{ $exp }}"
                                {{ old('experience', $job->experience ?? '') === $exp ? 'selected' : '' }}>
                                {{ $exp }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Salary Min --}}
                    <div class="col-md-6">
                        <label class="form-label">Salary Min <small class="text-muted">(annual, optional)</small></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" name="salary_min"
                                   class="form-control @error('salary_min') is-invalid @enderror"
                                   placeholder="80000" min="0" step="1000"
                                   value="{{ old('salary_min', $job->salary_min ?? '') }}">
                            @error('salary_min')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    {{-- Salary Max --}}
                    <div class="col-md-6">
                        <label class="form-label">Salary Max <small class="text-muted">(annual, optional)</small></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" name="salary_max"
                                   class="form-control @error('salary_max') is-invalid @enderror"
                                   placeholder="120000" min="0" step="1000"
                                   value="{{ old('salary_max', $job->salary_max ?? '') }}">
                            @error('salary_max')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        @error('salary_max')
                            <div class="text-danger mt-1" style="font-size:.82rem">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Deadline — KEY FIX: type="date" sends Y-m-d, which MySQL DATE accepts --}}
                    <div class="col-md-6">
                        <label class="form-label">Application Deadline <small class="text-muted">(optional)</small></label>
                        <input type="date" name="deadline"
                               class="form-control @error('deadline') is-invalid @enderror"
                               min="{{ date('Y-m-d') }}"
                               value="{{ old('deadline', isset($job) && $job->deadline ? $job->deadline->format('Y-m-d') : '') }}">
                        <small class="text-muted">Leave blank for no deadline.</small>
                        @error('deadline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Vacancies --}}
                    <div class="col-md-6">
                        <label class="form-label">Number of Openings</label>
                        <input type="number" name="vacancies"
                               class="form-control @error('vacancies') is-invalid @enderror"
                               placeholder="1" min="1" max="9999"
                               value="{{ old('vacancies', $job->vacancies ?? 1) }}">
                        @error('vacancies')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                </div>

                <h6 class="font-display fw-bold mb-4 pb-3 border-bottom">Job Details</h6>

                {{-- Description --}}
                <div class="mb-4">
                    <label class="form-label">Job Description <span class="text-danger">*</span></label>
                    <textarea name="description"
                              class="form-control @error('description') is-invalid @enderror"
                              rows="7"
                              placeholder="Describe the role, responsibilities, and what makes it unique...">{{ old('description', $job->description ?? '') }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Requirements --}}
                <div class="mb-4">
                    <label class="form-label">Requirements <small class="text-muted">(one per line)</small></label>
                    <textarea name="requirements" class="form-control" rows="5"
                              placeholder="- 3+ years of relevant experience&#10;- Strong communication skills&#10;- Team player">{{ old('requirements', $job->requirements ?? '') }}</textarea>
                </div>

                {{-- Benefits --}}
                <div class="mb-4">
                    <label class="form-label">Benefits & Perks <small class="text-muted">(one per line)</small></label>
                    <textarea name="benefits" class="form-control" rows="4"
                              placeholder="- Health & Dental Insurance&#10;- Remote-friendly&#10;- Annual learning budget">{{ old('benefits', $job->benefits ?? '') }}</textarea>
                </div>

                {{-- Skills --}}
                <div class="mb-4">
                    <label class="form-label">Required Skills <small class="text-muted">(comma-separated)</small></label>
                    <input type="text" name="skills" class="form-control"
                           placeholder="Laravel, React.js, MySQL, Docker..."
                           value="{{ old('skills', $job->skills ?? '') }}">
                    <small class="text-muted">These help candidates find your job via search.</small>
                </div>

                {{-- Status --}}
                <div class="mb-4">
                    <label class="form-label d-block">Status <span class="text-danger">*</span></label>
                    <div class="d-flex gap-4 flex-wrap">
                        @foreach(['open' => 'Open (visible to candidates)', 'closed' => 'Closed', 'draft' => 'Draft (hidden)'] as $val => $label)
                        <div class="form-check">
                            <input class="form-check-input" type="radio"
                                   name="status" value="{{ $val }}"
                                   id="status_{{ $val }}"
                                   {{ old('status', $job->status ?? 'open') === $val ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_{{ $val }}">{{ $label }}</label>
                        </div>
                        @endforeach
                    </div>
                    @error('status')<div class="text-danger mt-1" style="font-size:.82rem">{{ $message }}</div>@enderror
                </div>

                {{-- Actions --}}
                <div class="d-flex gap-3 justify-content-end pt-3 border-top">
                    <a href="{{ route('company.jobs-list') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary px-5">
                        <i class="bi bi-{{ isset($job) ? 'check-circle' : 'plus-circle' }} me-2"></i>
                        {{ isset($job) ? 'Update Job' : 'Publish Job' }}
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection