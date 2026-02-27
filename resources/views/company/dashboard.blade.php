@extends('layouts.dashboard')
@section('title', 'Company Dashboard – JobNest')
@section('page-title', 'Company Dashboard')

@section('sidebar-nav')
    @include('partials.company-sidebar')
@endsection

@section('content')

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-briefcase"></i></div>
            <div><div class="stat-val">{{ $stats['active_jobs'] }}</div><div class="stat-lbl">Active Jobs</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon amber"><i class="bi bi-people"></i></div>
            <div>
                <div class="stat-val">{{ $stats['total_applications'] }}</div>
                <div class="stat-lbl">Applicants</div>
                <div class="stat-change up" style="font-size:.72rem">{{ $stats['pending'] }} pending</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="bi bi-star"></i></div>
            <div><div class="stat-val">{{ $stats['shortlisted'] }}</div><div class="stat-lbl">Shortlisted</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-person-check"></i></div>
            <div><div class="stat-val">{{ $stats['hired'] }}</div><div class="stat-lbl">Hired</div></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="dash-card">
            <div class="dash-card-title">
                Active Job Listings
                <a href="{{ route('company.jobs.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus me-1"></i>Post Job</a>
            </div>
            @if($jobs->isEmpty())
            <div class="empty-state" style="padding:30px">
                <div style="font-size:2rem;opacity:.3;margin-bottom:8px"><i class="bi bi-briefcase"></i></div>
                <p class="mb-2" style="font-size:.88rem">No jobs yet.</p>
                <a href="{{ route('company.jobs.create') }}" class="btn btn-primary btn-sm">Post Your First Job</a>
            </div>
            @else
            <div class="table-responsive">
                <table class="jn-table w-100">
                    <thead><tr><th>Job Title</th><th>Applicants</th><th>Posted</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                        @foreach($jobs as $job)
                        <tr>
                            <td>
                                <div class="fw-semibold" style="font-size:.88rem">{{ $job->title }}</div>
                                <span class="job-tag" style="font-size:.72rem">{{ $job->type }}</span>
                            </td>
                            <td>
                                <a href="{{ route('company.job-applicants', $job->id) }}" class="text-decoration-none">
                                    <strong class="text-primary">{{ $job->applications_count }}</strong>
                                    <span style="font-size:.78rem;color:var(--text-muted)"> applied</span>
                                </a>
                            </td>
                            <td><span style="font-size:.82rem;color:var(--text-muted)">{{ $job->created_at->format('M d') }}</span></td>
                            <td><span class="badge-status badge-{{ $job->status }}">{{ ucfirst($job->status) }}</span></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('company.jobs.edit', $job->id) }}" class="btn btn-outline-primary btn-sm px-2 py-1" style="font-size:.72rem"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('company.jobs.destroy', $job->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm px-2 py-1" style="font-size:.72rem" onclick="return confirm('Delete this job?')"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3 text-end">
                <a href="{{ route('company.jobs-list') }}" style="font-size:.85rem;color:var(--primary)">View all jobs →</a>
            </div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="dash-card mb-4">
            <div class="dash-card-title">
                Recent Applicants
                <a href="{{ route('company.applicants') }}" class="btn btn-outline-primary btn-sm">View All</a>
            </div>
            @if($recentApplications->isEmpty())
            <div class="text-center py-3" style="color:var(--text-muted);font-size:.85rem">
                <i class="bi bi-people d-block mb-2" style="font-size:1.6rem;opacity:.3"></i>No applicants yet.
            </div>
            @else
            @foreach($recentApplications as $app)
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="applicant-avatar">{{ strtoupper(substr($app->candidate->name ?? 'U', 0, 1)) }}</div>
                <div class="flex-grow-1">
                    <div class="fw-semibold" style="font-size:.85rem">{{ $app->candidate->name ?? '—' }}</div>
                    <div style="font-size:.75rem;color:var(--text-muted)">{{ $app->job->title ?? '' }}</div>
                </div>
                <span class="badge-status badge-{{ $app->status }}" style="font-size:.7rem">{{ $app->status_label }}</span>
            </div>
            @endforeach
            @endif
        </div>

        <div class="dash-card">
            <div class="dash-card-title">Quick Actions</div>
            <div class="d-grid gap-2">
                <a href="{{ route('company.jobs.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle me-2"></i>Post New Job</a>
                <a href="{{ route('company.applicants') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-people me-2"></i>Browse Applicants</a>
                <a href="{{ route('company.profile') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-building me-2"></i>Edit Company Profile</a>
                <a href="{{ route('company.analytics') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-graph-up me-2"></i>View Analytics</a>
            </div>
        </div>
    </div>
</div>

@endsection
