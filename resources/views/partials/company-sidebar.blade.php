{{-- resources/views/partials/company-sidebar.blade.php --}}
@php $current = request()->route()->getName(); @endphp

<div class="nav-section-label">Main</div>
<a href="{{ route('company.dashboard') }}"   class="sidebar-link {{ $current === 'company.dashboard' ? 'active' : '' }}">
    <i class="bi bi-grid-1x2"></i>Overview
</a>

<div class="nav-section-label">Jobs</div>
<a href="{{ route('company.jobs-list') }}"   class="sidebar-link {{ $current === 'company.jobs-list' ? 'active' : '' }}">
    <i class="bi bi-briefcase"></i>Job Listings
</a>
<a href="{{ route('company.jobs.create') }}" class="sidebar-link {{ $current === 'company.jobs.create' ? 'active' : '' }}">
    <i class="bi bi-plus-circle"></i>Post New Job
</a>

<div class="nav-section-label">Recruiting</div>
<a href="{{ route('company.applicants') }}"  class="sidebar-link {{ $current === 'company.applicants' ? 'active' : '' }}">
    <i class="bi bi-people"></i>Applicants
    @php
        $pendingCount = \App\Models\Application::forCompany(auth()->user()->company?->id ?? 0)
            ->where('status', 'pending')->count();
    @endphp
    @if($pendingCount)
    <span class="badge bg-primary ms-auto rounded-pill" style="font-size:0.68rem">{{ $pendingCount }}</span>
    @endif
</a>
<a href="#" class="sidebar-link"><i class="bi bi-person-lines-fill"></i>Browse Candidates</a>

<div class="nav-section-label">Company</div>
<a href="{{ route('company.profile') }}"     class="sidebar-link {{ $current === 'company.profile' ? 'active' : '' }}">
    <i class="bi bi-building"></i>Company Profile
</a>
<a href="{{ route('company.analytics') }}"  class="sidebar-link {{ $current === 'company.analytics' ? 'active' : '' }}">
    <i class="bi bi-graph-up"></i>Analytics
</a>

<div class="nav-section-label">Account</div>
<a href="#" class="sidebar-link"><i class="bi bi-credit-card"></i>Billing</a>
<a href="#" class="sidebar-link"><i class="bi bi-gear"></i>Settings</a>
