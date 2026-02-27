@extends('layouts.dashboard')
@section('title', 'Dashboard – JobNest')
@section('page-title', 'My Dashboard')

@section('sidebar-nav')
    @include('partials.candidate-sidebar')
@endsection

@section('content')

{{-- Welcome Banner --}}
<div class="mb-4 p-4 rounded-3" style="background:linear-gradient(135deg,#1d4ed8,#06b6d4)">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h5 class="font-display fw-black text-white mb-1">
                Good 
                {{ 
                    now()->hour < 12 
                        ? 'morning' 
                        : (now()->hour < 18 ? 'afternoon' : 'evening') 
                }},
                {{ strtok(auth()->user()->name, ' ') }}! 👋
            </h5>
            <p class="mb-0 text-white" style="opacity:.8;font-size:.9rem">
                @if($stats['profile_pct'] < 100)
                    Your profile is <strong>{{ $stats['profile_pct'] }}%</strong> complete. Finish it to unlock more matches.
                @else
                    Your profile is 100% complete. You have <strong>{{ $stats['total_applications'] }}</strong> application(s) active.
                @endif
            </p>
        </div>
        <a href="{{ route('jobs.index') }}" class="btn btn-light text-primary fw-bold">Browse Jobs <i class="bi bi-arrow-right ms-1"></i></a>
    </div>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-send"></i></div>
            <div><div class="stat-val">{{ $stats['total_applications'] }}</div><div class="stat-lbl">Applications</div></div>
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
            <div class="stat-icon green"><i class="bi bi-trophy"></i></div>
            <div><div class="stat-val">{{ $stats['hired'] }}</div><div class="stat-lbl">Hired</div></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon amber"><i class="bi bi-bookmark"></i></div>
            <div><div class="stat-val">{{ $stats['saved_jobs'] }}</div><div class="stat-lbl">Saved Jobs</div></div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Left Column --}}
    <div class="col-lg-7">
        {{-- Recent Applications --}}
        <div class="dash-card mb-4">
            <div class="dash-card-title">
                Recent Applications
                <a href="{{ route('candidate.applications') }}" class="btn btn-outline-primary btn-sm">View All</a>
            </div>
            @if($applications->isEmpty())
            <div class="empty-state" style="padding:30px 20px">
                <div style="font-size:2rem;opacity:.3;margin-bottom:8px"><i class="bi bi-send"></i></div>
                <p class="mb-2" style="font-size:0.88rem">No applications yet.</p>
                <a href="{{ route('jobs.index') }}" class="btn btn-primary btn-sm">Find Jobs</a>
            </div>
            @else
            <div class="table-responsive">
                <table class="jn-table w-100">
                    <thead><tr><th>Job</th><th>Company</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody>
                        @foreach($applications as $app)
                        <tr>
                            <td>
                           @if($app->job)
                                <a href="{{ route('jobs.show', $app->job->id) }}"
                                class="fw-semibold text-decoration-none"
                                style="font-size:.88rem;color:var(--text-dark)">
                                    {{ $app->job->title }}
                                </a>
                            @else
                                —
                            @endif
                            </td>
                            <td><span style="font-size:.82rem;color:var(--text-muted)">{{ $app->job->company->company_name ?? '—' }}</span></td>
                            <td><span class="badge-status {{ $app->badge_class }}">{{ $app->status_label }}</span></td>
                            <td><span style="font-size:.75rem;color:var(--text-light)">{{ $app->created_at->format('M d') }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

        {{-- Saved Jobs Preview --}}
        <div class="dash-card">
            <div class="dash-card-title">
                Saved Jobs
                <a href="{{ route('candidate.saved-jobs') }}" class="btn btn-outline-primary btn-sm">View All</a>
            </div>
            @if($savedJobs->isEmpty())
            <div class="text-center py-3" style="color:var(--text-muted);font-size:.88rem">
                <i class="bi bi-bookmark d-block mb-2" style="font-size:1.6rem;opacity:.3"></i>
                No saved jobs yet.
                <a href="{{ route('jobs.index') }}" class="auth-link d-block mt-1">Browse jobs</a>
            </div>
            @else
            @foreach($savedJobs as $job)
            <div class="d-flex align-items-center gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                <div style="width:38px;height:38px;border-radius:9px;background:var(--primary-xlight);display:flex;align-items:center;justify-content:center;color:var(--primary);flex-shrink:0">
                    <i class="bi bi-briefcase" style="font-size:.9rem"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-semibold" style="font-size:.88rem">
                        <a href="{{ route('jobs.show', $job->id) }}" class="text-decoration-none" style="color:var(--text-dark)">{{ $job->title }}</a>
                    </div>
                    <div style="font-size:.75rem;color:var(--text-muted)">{{ $job->company->company_name ?? '' }} · {{ $job->location }}</div>
                </div>
                <div class="text-end">
                    <div class="job-salary" style="font-size:.82rem">{{ $job->salary_range }}</div>
                    <form action="{{ route('jobs.unsave', $job->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-link p-0" style="font-size:.72rem;color:#dc2626" title="Unsave">
                            <i class="bi bi-bookmark-x"></i>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
            @endif
        </div>
    </div>

    {{-- Right Column --}}
    <div class="col-lg-5">
        @include('partials.profile-completion', ['user' => auth()->user()])

        <div class="dash-card">
            <div class="dash-card-title">Quick Actions</div>
            <div class="d-grid gap-2">
                <a href="{{ route('jobs.index') }}" class="btn btn-primary btn-sm"><i class="bi bi-search me-2"></i>Browse Jobs</a>
                <a href="{{ route('candidate.applications') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-send me-2"></i>My Applications</a>
                <a href="{{ route('candidate.saved-jobs') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-bookmark me-2"></i>Saved Jobs</a>
                <a href="{{ route('candidate.profile') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-person-circle me-2"></i>Edit Profile</a>
            </div>
        </div>
    </div>
</div>

@endsection
