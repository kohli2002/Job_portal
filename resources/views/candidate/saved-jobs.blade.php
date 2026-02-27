@extends('layouts.dashboard')
@section('title', 'Saved Jobs – JobNest')
@section('page-title', 'Saved Jobs')

@section('sidebar-nav')
    @include('partials.candidate-sidebar')
@endsection

@section('content')

<div class="dash-page-header">
    <div>
        <div class="dash-page-title">Saved Jobs</div>
        <div class="dash-breadcrumb">
            <a href="{{ route('candidate.dashboard') }}">Dashboard</a>
            <span class="mx-1">›</span> Saved Jobs
        </div>
    </div>
    <a href="{{ route('jobs.index') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-search me-1"></i>Browse More Jobs
    </a>
</div>

{{-- ── Search ──────────────────────────────────────────────────────────── --}}
<div class="filter-bar mb-4">
    <form method="GET" action="{{ route('candidate.saved-jobs') }}" class="d-flex gap-2 align-items-end flex-wrap">
        <div class="flex-grow-1">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Search saved jobs..." value="{{ request('search') }}">
        </div>
        <button type="submit" class="btn btn-primary btn-sm">
            <i class="bi bi-search me-1"></i>Search
        </button>
        <a href="{{ route('candidate.saved-jobs') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
    </form>
</div>

{{-- ── Saved Jobs Grid ─────────────────────────────────────────────────── --}}
@if($savedJobs->isEmpty())
<div class="empty-state">
    <div class="empty-state-icon"><i class="bi bi-bookmark"></i></div>
    <h5>No saved jobs yet</h5>
    <p>Click the bookmark icon on any job to save it here for later.</p>
    <a href="{{ route('jobs.index') }}" class="btn btn-primary btn-sm">Browse Jobs</a>
</div>
@else

<div class="row g-3 mb-3">
    @foreach($savedJobs as $job)
    <div class="col-md-6 col-lg-4" id="saved-card-{{ $job->id }}">
        <div class="saved-job-card h-100">
            {{-- Header --}}
            <div class="d-flex align-items-start justify-content-between mb-3">
                <div class="job-card-logo" style="margin-bottom:0">
                    <i class="bi bi-briefcase"></i>
                </div>
                {{-- Unsave button --}}
                <form action="{{ route('jobs.unsave', $job->id) }}" method="POST"
                      onsubmit="unsaveJob(event, {{ $job->id }})">
                    @csrf @method('DELETE')
                    <button type="submit" class="unsave-btn" title="Remove from saved">
                        <i class="bi bi-bookmark-x-fill"></i>
                    </button>
                </form>
            </div>

            <div class="job-title mb-1">
                <a href="{{ route('jobs.show', $job->id) }}"
                   class="text-decoration-none" style="color:var(--text-dark)">
                    {{ $job->title }}
                </a>
            </div>
            <div class="job-company mb-2">
                <i class="bi bi-building me-1"></i>
                {{ $job->company->company_name ?? '—' }}
            </div>

            <div class="job-tags mb-3">
                <span class="job-tag"><i class="bi bi-geo-alt me-1"></i>{{ $job->location }}</span>
                <span class="job-tag {{ $job->type === 'Remote' ? 'green' : '' }}">{{ $job->type }}</span>
                @if($job->status !== 'open')
                <span class="job-tag" style="background:#fef2f2;color:#dc2626">Closed</span>
                @endif
            </div>

            <div class="d-flex justify-content-between align-items-center pt-2"
                 style="border-top:1px solid var(--border)">
                <span class="job-salary">{{ $job->salary_range }}</span>
                <span style="font-size:0.72rem;color:var(--text-light)">
                    Saved {{ $job->pivot->created_at?->diffForHumans() ?? '' }}
                </span>
            </div>

            {{-- Apply / View buttons --}}
            <div class="d-flex gap-2 mt-3">
                @if($job->status === 'open')
                    @if(! auth()->user()->applications()->where('job_id', $job->id)->exists())
                    <a href="{{ route('jobs.show', $job->id) }}"
                       class="btn btn-primary btn-sm flex-fill">
                        <i class="bi bi-send me-1"></i>Apply Now
                    </a>
                    @else
                    <span class="btn btn-sm flex-fill text-center" style="background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;font-weight:600">
                        <i class="bi bi-check-circle me-1"></i>Applied
                    </span>
                    @endif
                @else
                <span class="btn btn-sm flex-fill text-center" style="background:var(--bg-light);color:var(--text-muted);border:1px solid var(--border)">
                    Closed
                </span>
                @endif
                <a href="{{ route('jobs.show', $job->id) }}"
                   class="btn btn-outline-secondary btn-sm" title="View Details">
                    <i class="bi bi-eye"></i>
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>

@if($savedJobs->hasPages())
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-2">
    <p class="text-muted mb-0" style="font-size:0.85rem">
        {{ $savedJobs->total() }} saved job{{ $savedJobs->total() === 1 ? '' : 's' }}
    </p>
    {{ $savedJobs->withQueryString()->links() }}
</div>
@endif

@endif
@endsection

@push('scripts')
<script>
function unsaveJob(event, jobId) {
    event.preventDefault();
    const form = event.target;
    const card = document.getElementById('saved-card-' + jobId);

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: new FormData(form),
    })
    .then(() => {
        card.style.transition = 'opacity 0.3s, transform 0.3s';
        card.style.opacity    = '0';
        card.style.transform  = 'scale(0.95)';
        setTimeout(() => card.remove(), 300);
    })
    .catch(() => form.submit()); // fallback to regular form submit
}
</script>
@endpush
