@extends('layouts.dashboard')
@section('title', 'Analytics – JobNest')
@section('page-title', 'Analytics')

@section('sidebar-nav')
    @include('partials.company-sidebar')
@endsection

@section('content')

<div class="dash-page-header">
    <div>
        <div class="dash-page-title">Recruitment Analytics</div>
        <div class="dash-breadcrumb">
            <a href="{{ route('company.dashboard') }}">Dashboard</a> <span class="mx-1">›</span> Analytics
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Applications by Status --}}
    <div class="col-lg-5">
        <div class="dash-card">
            <div class="dash-card-title">Applications by Status</div>
            @php
                $total      = $byStatus->sum();
                $statusMeta = [
                    'pending'     => ['#f59e0b', 'Pending'],
                    'shortlisted' => ['#7c3aed', 'Shortlisted'],
                    'interviewed' => ['#b45309', 'Interviewed'],
                    'hired'       => ['#16a34a', 'Hired'],
                    'rejected'    => ['#dc2626', 'Rejected'],
                ];
            @endphp
            @if($total == 0)
                <div class="empty-state" style="padding:30px"><p>No applications yet.</p></div>
            @else
                @foreach($statusMeta as $status => [$color, $label])
                @php $count = $byStatus[$status] ?? 0; $pct = $total > 0 ? round($count / $total * 100) : 0; @endphp
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1" style="font-size:.85rem">
                        <span style="font-weight:600;color:var(--text-mid)">{{ $label }}</span>
                        <span style="font-weight:700;color:{{ $color }}">{{ $count }} ({{ $pct }}%)</span>
                    </div>
                    <div class="progress" style="height:8px;border-radius:50px;background:#e2e8f0">
                        <div class="progress-bar" style="width:{{ $pct }}%;background:{{ $color }};border-radius:50px"></div>
                    </div>
                </div>
                @endforeach
                <div class="mt-3 pt-3 border-top d-flex justify-content-between">
                    <span style="font-size:.85rem;color:var(--text-muted)">Total Applications</span>
                    <span class="fw-bold">{{ $total }}</span>
                </div>
            @endif
        </div>
    </div>

    {{-- Top Jobs --}}
    <div class="col-lg-7">
        <div class="dash-card">
            <div class="dash-card-title">Top Jobs by Applications</div>
            @if($topJobs->isEmpty())
                <div class="empty-state" style="padding:30px"><p>No jobs posted yet.</p></div>
            @else
            @php $max = $topJobs->max('applications_count') ?: 1; @endphp
            @foreach($topJobs as $job)
            <div class="mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <div>
                        <span class="fw-semibold" style="font-size:.88rem">{{ $job->title }}</span>
                        <span class="job-tag ms-2" style="font-size:.72rem">{{ $job->type }}</span>
                    </div>
                    <span class="fw-bold text-primary">{{ $job->applications_count }}</span>
                </div>
                <div class="progress" style="height:6px;border-radius:50px;background:#e2e8f0">
                    <div class="progress-bar" style="width:{{ round($job->applications_count / $max * 100) }}%;background:var(--primary);border-radius:50px"></div>
                </div>
                <div class="d-flex justify-content-between mt-1" style="font-size:.72rem;color:var(--text-muted)">
                    <span>{{ $job->location }}</span>
                    <a href="{{ route('company.job-applicants', $job->id) }}" style="color:var(--primary)">View applicants →</a>
                </div>
            </div>
            @endforeach
            @endif
        </div>
    </div>

    {{-- Applications over 30 days --}}
    <div class="col-12">
        <div class="dash-card">
            <div class="dash-card-title">Applications – Last 30 Days</div>
            @if($dailyApps->isEmpty())
                <div class="empty-state" style="padding:30px"><p>No application data for this period.</p></div>
            @else
            <div style="overflow-x:auto">
                <div style="min-width:600px;height:160px;display:flex;align-items:flex-end;gap:6px;padding:0 4px">
                    @php $maxVal = $dailyApps->max() ?: 1; @endphp
                    @foreach($dailyApps as $date => $count)
                    @php $h = max(4, round($count / $maxVal * 140)); @endphp
                    <div title="{{ $date }}: {{ $count }} application(s)"
                         style="flex:1;min-width:12px;height:{{ $h }}px;background:var(--primary);border-radius:4px 4px 0 0;opacity:.85;cursor:pointer;transition:opacity .2s"
                         onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=.85">
                    </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-between mt-1" style="font-size:.72rem;color:var(--text-muted)">
                    <span>{{ $dailyApps->keys()->first() }}</span>
                    <span>Total: <strong>{{ $dailyApps->sum() }}</strong></span>
                    <span>{{ $dailyApps->keys()->last() }}</span>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
