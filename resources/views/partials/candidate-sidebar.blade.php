{{-- resources/views/partials/candidate-sidebar.blade.php --}}
@php $current = request()->route()->getName(); @endphp

<div class="nav-section-label">Main</div>
<a href="{{ route('candidate.dashboard') }}"   class="sidebar-link {{ str_starts_with($current, 'candidate.dashboard') ? 'active' : '' }}">
    <i class="bi bi-grid-1x2"></i>Dashboard
</a>
<a href="{{ route('jobs.index') }}"             class="sidebar-link">
    <i class="bi bi-search"></i>Browse Jobs
</a>

<div class="nav-section-label">My Activity</div>
<a href="{{ route('candidate.applications') }}" class="sidebar-link {{ $current === 'candidate.applications' ? 'active' : '' }}">
    <i class="bi bi-send"></i>My Applications
    @php $appCount = auth()->user()->applications()->count(); @endphp
    @if($appCount)
    <span class="badge bg-primary ms-auto rounded-pill" style="font-size:0.68rem">{{ $appCount }}</span>
    @endif
</a>
<a href="{{ route('candidate.saved-jobs') }}"   class="sidebar-link {{ $current === 'candidate.saved-jobs' ? 'active' : '' }}">
    <i class="bi bi-bookmark"></i>Saved Jobs
    @php $savedCount = auth()->user()->savedJobs()->count(); @endphp
    @if($savedCount)
    <span class="badge bg-primary ms-auto rounded-pill" style="font-size:0.68rem">{{ $savedCount }}</span>
    @endif
</a>

<div class="nav-section-label">Profile</div>
<a href="{{ route('candidate.profile') }}"      class="sidebar-link {{ $current === 'candidate.profile' ? 'active' : '' }}">
    <i class="bi bi-person"></i>My Profile
    @php $pct = auth()->user()->profileCompletion(); @endphp
    @if($pct < 100)
    <span class="ms-auto badge rounded-pill" style="font-size:0.65rem;background:#fef3c7;color:#d97706;">{{ $pct }}%</span>
    @endif
</a>
{{-- 
<div class="nav-section-label">Account</div>
<a href="#" class="sidebar-link"><i class="bi bi-bell"></i>Job Alerts</a>
<a href="#" class="sidebar-link"><i class="bi bi-gear"></i>Settings</a> --}}


<div class="nav-section-label">Account</div>
<a href="{{ route('candidate.job-alerts') }}" class="sidebar-link {{ $current === 'candidate.job-alerts' ? 'active' : '' }}">
    <i class="bi bi-bell"></i>Job Alerts
</a>
<a href="{{ route('candidate.settings') }}" class="sidebar-link {{ $current === 'candidate.settings' ? 'active' : '' }}">
    <i class="bi bi-gear"></i>Settings
</a>