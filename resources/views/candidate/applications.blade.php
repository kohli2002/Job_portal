@extends('layouts.dashboard')
@section('title', 'My Applications – JobNest')
@section('page-title', 'My Applications')

@section('sidebar-nav')
    @include('partials.candidate-sidebar')
@endsection

@section('content')

<div class="dash-page-header">
    <div>
        <div class="dash-page-title">My Applications</div>
        <div class="dash-breadcrumb">
            <a href="{{ route('candidate.dashboard') }}">Dashboard</a>
            <span class="mx-1">›</span> Applications
        </div>
    </div>
    <a href="{{ route('jobs.index') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-search me-1"></i>Find More Jobs
    </a>
</div>

{{-- ── Status tabs ─────────────────────────────────────────────────────── --}}
@php
    $user       = auth()->user();
    $activeTab  = request('status', '');
    $tabCounts  = [
        ''            => $user->applications()->count(),
        'pending'     => $user->applications()->where('status','pending')->count(),
        'shortlisted' => $user->applications()->where('status','shortlisted')->count(),
        'interviewed' => $user->applications()->where('status','interviewed')->count(),
        'hired'       => $user->applications()->where('status','hired')->count(),
        'rejected'    => $user->applications()->where('status','rejected')->count(),
    ];
    $tabLabels = [
        ''            => 'All',
        'pending'     => 'Pending',
        'shortlisted' => 'Shortlisted',
        'interviewed' => 'Interviewed',
        'hired'       => 'Hired',
        'rejected'    => 'Rejected',
    ];
@endphp

<div class="status-tabs">
    @foreach($tabLabels as $val => $label)
    <a href="{{ route('candidate.applications', $val ? ['status' => $val] : []) }}"
       class="status-tab {{ $activeTab === $val ? 'active' : '' }}">
        {{ $label }}
        <span class="tab-count">{{ $tabCounts[$val] }}</span>
    </a>
    @endforeach
</div>

{{-- ── Search ──────────────────────────────────────────────────────────── --}}
<div class="filter-bar mb-4">
    <form method="GET" action="{{ route('candidate.applications') }}" class="d-flex gap-2 align-items-end flex-wrap">
        @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
        <div class="flex-grow-1">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Search by job title..." value="{{ request('search') }}">
        </div>
        <button type="submit" class="btn btn-primary btn-sm">
            <i class="bi bi-search me-1"></i>Search
        </button>
        <a href="{{ route('candidate.applications') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
    </form>
</div>

{{-- ── Applications List ────────────────────────────────────────────────── --}}
@if($applications->isEmpty())
<div class="empty-state">
    <div class="empty-state-icon"><i class="bi bi-send"></i></div>
    <h5>No applications yet</h5>
    <p>Browse jobs and start applying to track them here.</p>
    <a href="{{ route('jobs.index') }}" class="btn btn-primary btn-sm">Browse Jobs</a>
</div>
@else

<div class="dash-card">
    <div class="table-responsive">
        <table class="jn-table w-100">
            <thead>
                <tr>
                    <th>Job Title</th>
                    <th>Company</th>
                    <th>Type</th>
                    <th>Applied Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $app)
                <tr class="{{ $app->status === 'hired' ? 'app-row-hired' : '' }}">
                    {{-- Job --}}
                    <td>
                        <td>
                            @if($app->job)
                                <a href="{{ route('jobs.show', $app->job->id) }}"
                                class="btn btn-outline-primary btn-sm px-2 py-1"
                                style="font-size:0.72rem"
                                title="View Job">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <div style="font-size:0.75rem;color:var(--text-muted)">
                                    <i class="bi bi-geo-alt me-1"></i>{{ $app->job->location }}
                                </div>
                            @else
                                —
                            @endif
                        </td>
                           {{-- class="fw-semibold text-decoration-none" style="color:var(--text-dark);font-size:0.9rem"> --}}
                            {{ $app->job->title ?? '—' }}
                        </a>
                        <div style="font-size:0.75rem;color:var(--text-muted)">
                            <i class="bi bi-geo-alt me-1"></i>{{ $app->job->location ?? '' }}
                        </div>
                    </td>

                    {{-- Company --}}
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px;height:32px;border-radius:8px;background:var(--primary-xlight);display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:0.85rem;flex-shrink:0">
                                <i class="bi bi-building"></i>
                            </div>
                            <span style="font-size:0.85rem;font-weight:500">
                                {{ $app->job->company->company_name ?? '—' }}
                            </span>
                        </div>
                    </td>

                    {{-- Type --}}
                    <td>
                        <span class="job-tag" style="font-size:0.75rem">{{ $app->job->type ?? '' }}</span>
                    </td>

                    {{-- Applied Date --}}
                    <td>
                        <span style="font-size:0.82rem;color:var(--text-muted)">
                            {{ $app->created_at->format('M d, Y') }}
                        </span>
                        <br>
                        <span style="font-size:0.72rem;color:var(--text-light)">
                            {{ $app->created_at->diffForHumans() }}
                        </span>
                    </td>

                    {{-- Status --}}
                    <td>
                        <span class="badge-status {{ $app->badge_class }}">
                            {{ $app->status_label }}
                        </span>
                        @if($app->status === 'shortlisted')
                        <div style="font-size:0.7rem;color:#7c3aed;margin-top:3px">
                            <i class="bi bi-star-fill me-1"></i>You're shortlisted!
                        </div>
                        @elseif($app->status === 'interviewed')
                        <div style="font-size:0.7rem;color:#b45309;margin-top:3px">
                            <i class="bi bi-calendar-check me-1"></i>Interview stage
                        </div>
                        @elseif($app->status === 'hired')
                        <div style="font-size:0.7rem;color:#065f46;margin-top:3px">
                            <i class="bi bi-trophy-fill me-1"></i>Congratulations!
                        </div>
                        @endif
                    </td>

                    {{-- Actions --}}
                    <td>
                        <div class="d-flex gap-1">

                            {{-- View Job --}}
                            @if($app->job)
                                <a href="{{ route('jobs.show', $app->job->id) }}"
                                class="btn btn-outline-primary btn-sm px-2 py-1"
                                style="font-size:0.72rem" title="View Job">
                                    <i class="bi bi-eye"></i>
                                </a>
                            @else
                                <span class="text-muted" style="font-size:0.75rem">Job removed</span>
                            @endif

                            {{-- Resume --}}
                            @if($app->hasResume())
                                <a href="{{ route('applications.resume', $app->id) }}"
                                class="btn btn-outline-secondary btn-sm px-2 py-1"
                                style="font-size:0.72rem" title="Download Resume" target="_blank">
                                    <i class="bi bi-download"></i>
                                </a>
                            @endif

                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($applications->hasPages())
    <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <p class="text-muted mb-0" style="font-size:0.85rem">
            Showing {{ $applications->firstItem() }}–{{ $applications->lastItem() }}
            of {{ $applications->total() }} applications
        </p>
        {{ $applications->withQueryString()->links() }}
    </div>
    @endif
</div>
@endif

@endsection
