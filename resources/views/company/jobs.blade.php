@extends('layouts.dashboard')
@section('title', 'Job Listings – JobNest')
@section('page-title', 'Job Listings')

@section('sidebar-nav')
    @include('partials.company-sidebar')
@endsection

@section('content')

<div class="dash-page-header">
    <div>
        <div class="dash-page-title">Active Job Listings</div>
        <div class="dash-breadcrumb">
            <a href="{{ route('company.dashboard') }}">Dashboard</a>
            <span class="mx-1">›</span> Jobs
        </div>
    </div>
    <a href="{{ route('company.jobs.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Post New Job
    </a>
</div>

{{-- ── Filter Bar ─────────────────────────────────────────────────────── --}}
<div class="filter-bar">
    <form method="GET" action="{{ route('company.jobs-list') }}" class="d-flex flex-wrap gap-2 align-items-end">
        <div class="flex-grow-1" style="min-width:200px">
            <label class="form-label mb-1" style="font-size:0.8rem;font-weight:600">Search</label>
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Job title..." value="{{ request('search') }}">
        </div>
        <div style="min-width:140px">
            <label class="form-label mb-1" style="font-size:0.8rem;font-weight:600">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">All Status</option>
                <option value="open"   {{ request('status') === 'open'   ? 'selected' : '' }}>Open</option>
                <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                <option value="draft"  {{ request('status') === 'draft'  ? 'selected' : '' }}>Draft</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm align-self-end">
            <i class="bi bi-funnel me-1"></i>Filter
        </button>
        <a href="{{ route('company.jobs-list') }}" class="btn btn-outline-secondary btn-sm align-self-end">Clear</a>
    </form>
</div>

{{-- ── Summary Cards ──────────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    @php
        $allJobs   = $company->jobs();
        $openCount = (clone $allJobs)->where('status', 'open')->count();
        $totalApps = \App\Models\Application::forCompany($company->id)->count();
    @endphp
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-briefcase"></i></div>
            <div><div class="stat-val">{{ $jobs->total() }}</div><div class="stat-lbl">Total Jobs</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-check-circle"></i></div>
            <div><div class="stat-val">{{ $openCount }}</div><div class="stat-lbl">Open</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon amber"><i class="bi bi-people"></i></div>
            <div><div class="stat-val">{{ $totalApps }}</div><div class="stat-lbl">Total Applicants</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="bi bi-person-check"></i></div>
            <div>
                <div class="stat-val">{{ \App\Models\Application::forCompany($company->id)->where('status','hired')->count() }}</div>
                <div class="stat-lbl">Hired</div>
            </div>
        </div>
    </div>
</div>

{{-- ── Jobs Table ──────────────────────────────────────────────────────── --}}
<div class="dash-card">
    @if($jobs->isEmpty())
    <div class="empty-state">
        <div class="empty-state-icon"><i class="bi bi-briefcase"></i></div>
        <h5>No jobs posted yet</h5>
        <p>Post your first job to start receiving applications.</p>
        <a href="{{ route('company.jobs.create') }}" class="btn btn-primary btn-sm">Post a Job</a>
    </div>
    @else
    <div class="table-responsive">
        <table class="jn-table w-100">
            <thead>
                <tr>
                    <th>Job Title</th>
                    <th>Type</th>
                    <th>Location</th>
                    <th>Applicants</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jobs as $job)
                <tr>
                    <td>
                        <div class="fw-semibold" style="font-size:0.9rem">{{ $job->title }}</div>
                        <div style="font-size:0.75rem;color:var(--text-muted)">{{ $job->category }}</div>
                    </td>
                    <td><span class="job-tag" style="font-size:0.75rem">{{ $job->type }}</span></td>
                    <td>
                        <span style="font-size:0.85rem;color:var(--text-muted)">
                            <i class="bi bi-geo-alt me-1"></i>{{ $job->location }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('company.job-applicants', $job->id) }}"
                           class="d-flex align-items-center gap-2 text-decoration-none">
                            <span class="fw-bold text-primary" style="font-size:1.05rem">
                                {{ $job->applications_count }}
                            </span>
                            <span style="font-size:0.78rem;color:var(--text-muted)">applied</span>
                            @if($job->applications_count > 0)
                            <i class="bi bi-arrow-right text-primary" style="font-size:0.75rem"></i>
                            @endif
                        </a>
                    </td>
                    <td>
                        @if($job->deadline)
                        <span style="font-size:0.82rem;color:{{ $job->deadline->isPast() ? '#dc2626' : 'var(--text-muted)' }}">
                            {{ $job->deadline->format('M d, Y') }}
                            @if($job->deadline->isPast())
                            <br><span style="font-size:0.7rem;color:#dc2626">Expired</span>
                            @endif
                        </span>
                        @else
                        <span style="font-size:0.8rem;color:var(--text-light)">No deadline</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge-status badge-{{ $job->status }}">{{ ucfirst($job->status) }}</span>
                    </td>
                    <td>
                        <div class="d-flex gap-1 flex-wrap">
                            {{-- View applicants --}}
                            <a href="{{ route('company.job-applicants', $job->id) }}"
                               class="btn btn-outline-primary btn-sm px-2 py-1" style="font-size:0.72rem"
                               title="View Applicants">
                                <i class="bi bi-people"></i>
                            </a>
                            {{-- Edit --}}
                            <a href="{{ route('company.jobs.edit', $job->id) }}"
                               class="btn btn-outline-secondary btn-sm px-2 py-1" style="font-size:0.72rem"
                               title="Edit Job">
                                <i class="bi bi-pencil"></i>
                            </a>
                            {{-- Toggle open/closed --}}
                            <form action="{{ route('company.jobs.update', $job->id) }}" method="POST" class="d-inline">
                                @csrf @method('PUT')
                                <input type="hidden" name="status"
                                       value="{{ $job->status === 'open' ? 'closed' : 'open' }}">
                                {{-- Pass through all other required fields --}}
                                <input type="hidden" name="title"       value="{{ $job->title }}">
                                <input type="hidden" name="description" value="{{ $job->description }}">
                                <input type="hidden" name="category"    value="{{ $job->category }}">
                                <input type="hidden" name="type"        value="{{ $job->type }}">
                                <input type="hidden" name="location"    value="{{ $job->location }}">
                                <button type="submit"
                                        class="btn btn-sm px-2 py-1 {{ $job->status === 'open' ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                        style="font-size:0.72rem"
                                        title="{{ $job->status === 'open' ? 'Close Job' : 'Reopen Job' }}">
                                    <i class="bi bi-{{ $job->status === 'open' ? 'pause-circle' : 'play-circle' }}"></i>
                                </button>
                            </form>
                            {{-- Delete --}}
                            <form action="{{ route('company.jobs.destroy', $job->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="btn btn-outline-danger btn-sm px-2 py-1"
                                        style="font-size:0.72rem"
                                        title="Delete Job"
                                        onclick="return confirm('Delete \'{{ addslashes($job->title) }}\'? This cannot be undone.')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($jobs->hasPages())
    <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <p class="text-muted mb-0" style="font-size:0.85rem">
            Showing {{ $jobs->firstItem() }}–{{ $jobs->lastItem() }} of {{ $jobs->total() }} jobs
        </p>
        {{ $jobs->withQueryString()->links() }}
    </div>
    @endif
    @endif
</div>

@endsection
