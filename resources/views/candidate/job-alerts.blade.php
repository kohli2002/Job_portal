@extends('layouts.dashboard')
@section('title', 'Job Alerts – JobNest')
@section('page-title', 'Job Alerts')

@section('sidebar-nav')
    @include('partials.candidate-sidebar')
@endsection

@section('content')

<div class="dash-page-header">
    <div>
        <div class="dash-page-title">Job Alerts</div>
        <div class="dash-breadcrumb">
            <a href="{{ route('candidate.dashboard') }}">Dashboard</a>
            <span class="mx-1">›</span> Job Alerts
        </div>
    </div>
</div>

<div class="row g-4">

    {{-- ── Alert Preferences Form ────────────────────────────────────────── --}}
    <div class="col-lg-7">
        <div class="dash-card">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                <div style="width:46px;height:46px;border-radius:12px;background:var(--primary-xlight);display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:1.3rem;flex-shrink:0">
                    <i class="bi bi-bell-fill"></i>
                </div>
                <div>
                    <h6 class="font-display fw-bold mb-0">Alert Preferences</h6>
                    <p class="mb-0" style="font-size:.82rem;color:var(--text-muted)">Get notified when jobs matching your criteria are posted.</p>
                </div>
            </div>

            <form action="{{ route('candidate.job-alerts.save') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-12">
                        <label class="form-label fw-semibold">Keywords</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background:var(--bg-light);border-color:var(--border)">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" name="alert_keywords" class="form-control"
                                   placeholder="e.g. Laravel Developer, Python, Marketing Manager"
                                   value="{{ old('alert_keywords', $alerts['keywords'] ?? '') }}">
                        </div>
                        <small class="text-muted">Separate multiple keywords with commas.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Job Category</label>
                        <select name="alert_category" class="form-select">
                            <option value="">Any Category</option>
                            @foreach(['Technology','Design','Marketing','Finance','Healthcare','Education','Engineering','Sales','Operations','HR','Legal','Other'] as $cat)
                            <option value="{{ $cat }}" {{ ($alerts['category'] ?? '') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Job Type</label>
                        <select name="alert_type" class="form-select">
                            <option value="">Any Type</option>
                            @foreach(['Full-time','Part-time','Contract','Freelance','Internship','Remote'] as $t)
                            <option value="{{ $t }}" {{ ($alerts['type'] ?? '') === $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Preferred Location</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background:var(--bg-light);border-color:var(--border)">
                                <i class="bi bi-geo-alt text-muted"></i>
                            </span>
                            <input type="text" name="alert_location" class="form-control"
                                   placeholder="e.g. New York, Remote, London"
                                   value="{{ old('alert_location', $alerts['location'] ?? '') }}">
                        </div>
                    </div>

                    {{-- Alert Frequency --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold">Alert Frequency</label>
                        <div class="row g-2 mt-1">
                            @foreach(['daily' => ['Daily','Receive alerts every day','bi-lightning-charge'], 'weekly' => ['Weekly','A summary every week','bi-calendar-week'], 'never' => ['Never','Pause all alerts','bi-bell-slash']] as $val => [$label, $desc, $icon])
                            <div class="col-md-4">
                                <label class="d-block cursor-pointer">
                                    <input type="radio" name="alert_frequency" value="{{ $val }}" class="d-none freq-radio"
                                           {{ ($alerts['frequency'] ?? 'weekly') === $val ? 'checked' : '' }}>
                                    <div class="freq-card p-3 rounded-3 border text-center {{ ($alerts['frequency'] ?? 'weekly') === $val ? 'freq-active' : '' }}"
                                         style="cursor:pointer;transition:all .2s;border-color:var(--border)">
                                        <i class="bi {{ $icon }} d-block mb-1" style="font-size:1.3rem;color:var(--primary)"></i>
                                        <div class="fw-semibold" style="font-size:.88rem">{{ $label }}</div>
                                        <div style="font-size:.73rem;color:var(--text-muted)">{{ $desc }}</div>
                                    </div>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Email Toggle --}}
                    <div class="col-12">
                        <div class="d-flex align-items-center justify-content-between p-3 rounded-3"
                             style="background:var(--bg-light);border:1px solid var(--border)">
                            <div>
                                <div class="fw-semibold" style="font-size:.9rem"><i class="bi bi-envelope me-2 text-primary"></i>Email Notifications</div>
                                <div style="font-size:.78rem;color:var(--text-muted)">Send matching jobs to {{ auth()->user()->email }}</div>
                            </div>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" name="email_alerts" value="1" role="switch"
                                       style="width:3rem;height:1.5rem;cursor:pointer"
                                       {{ ($alerts['email'] ?? true) ? 'checked' : '' }}>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-primary px-5">
                            <i class="bi bi-bell me-2"></i>Save Alert Preferences
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- ── Right: Suggested Jobs + Tips ────────────────────────────────── --}}
    <div class="col-lg-5">

        {{-- Suggested jobs based on profile --}}
        <div class="dash-card mb-4">
            <div class="dash-card-title">
                <span><i class="bi bi-stars me-2 text-primary"></i>Suggested For You</span>
                <a href="{{ route('jobs.index') }}" class="btn btn-outline-primary btn-sm">Browse All</a>
            </div>

            @if($suggestedJobs->isEmpty())
            <div class="text-center py-4" style="color:var(--text-muted)">
                <i class="bi bi-briefcase d-block mb-2" style="font-size:2rem;opacity:.3"></i>
                <p style="font-size:.85rem">
                    No suggested jobs yet.<br>
                    <a href="{{ route('candidate.profile') }}" style="color:var(--primary)">Complete your profile</a>
                    to get personalized suggestions.
                </p>
            </div>
            @else
            @foreach($suggestedJobs as $job)
            <div class="d-flex gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                <div style="width:40px;height:40px;border-radius:10px;background:var(--primary-xlight);display:flex;align-items:center;justify-content:center;color:var(--primary);flex-shrink:0">
                    <i class="bi bi-briefcase"></i>
                </div>
                <div class="flex-grow-1">
                    <a href="{{ route('jobs.show', $job->id) }}"
                       class="fw-semibold text-decoration-none d-block" style="font-size:.88rem;color:var(--text-dark)">
                        {{ $job->title }}
                    </a>
                    <div style="font-size:.75rem;color:var(--text-muted)">
                        {{ $job->company->company_name ?? '' }} · {{ $job->location }}
                    </div>
                    <div class="d-flex gap-2 mt-1">
                        <span class="job-tag" style="font-size:.7rem">{{ $job->type }}</span>
                        <span class="job-salary" style="font-size:.78rem">{{ $job->salary_range }}</span>
                    </div>
                </div>
                <form action="{{ route('jobs.save', $job->id) }}" method="POST" class="flex-shrink-0">
                    @csrf
                    <button type="submit" class="btn btn-link p-0 mt-1" title="Save job" style="color:var(--primary)">
                        <i class="bi bi-bookmark{{ auth()->user()->savedJobs->contains($job->id) ? '-fill' : '' }}" style="font-size:1rem"></i>
                    </button>
                </form>
            </div>
            @endforeach
            @endif
        </div>

        {{-- Tips Card --}}
        <div class="dash-card" style="background:linear-gradient(135deg,#eff6ff,#e0f2fe)">
            <div class="fw-bold font-display mb-3" style="font-size:.95rem">
                <i class="bi bi-lightbulb-fill text-primary me-2"></i>Tips for Better Alerts
            </div>
            @foreach([
                ['bi-check-circle-fill','#22c55e','Use specific job titles for more accurate results'],
                ['bi-check-circle-fill','#22c55e','Add your city or "Remote" for location-based alerts'],
                ['bi-check-circle-fill','#22c55e','Complete your profile to unlock smarter suggestions'],
                ['bi-check-circle-fill','#22c55e','Weekly digest is recommended to avoid inbox overload'],
            ] as [$icon, $color, $tip])
            <div class="d-flex gap-2 mb-2" style="font-size:.83rem;color:var(--text-mid)">
                <i class="bi {{ $icon }} flex-shrink-0 mt-1" style="color:{{ $color }}"></i>
                <span>{{ $tip }}</span>
            </div>
            @endforeach
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>

document.querySelectorAll('.freq-radio').forEach(radio => {
    radio.addEventListener('change', () => {
        document.querySelectorAll('.freq-card').forEach(c => {
            c.classList.remove('freq-active');
            c.style.borderColor = 'var(--border)';
            c.style.background  = '';
        });
        const card = radio.nextElementSibling;
        card.classList.add('freq-active');
        card.style.borderColor = 'var(--primary)';
        card.style.background  = 'var(--primary-xlight)';
    });
});
// Init on load
document.querySelectorAll('.freq-radio:checked').forEach(radio => {
    const card = radio.nextElementSibling;
    card.style.borderColor = 'var(--primary)';
    card.style.background  = 'var(--primary-xlight)';
});
</script>
@endpush
