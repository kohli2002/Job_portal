@extends('layouts.dashboard')
@section('title', 'Admin Dashboard – JobNest')
@section('page-title', 'Admin Dashboard')

@section('sidebar-nav')
<div class="nav-section-label">Main</div>
<a href="{{ route('admin.dashboard') }}" class="sidebar-link active"><i class="bi bi-grid-1x2"></i>Overview</a>
<a href="{{ route('admin.jobs') }}" class="sidebar-link"><i class="bi bi-briefcase"></i>All Jobs</a>
<a href="{{ route('admin.companies') }}" class="sidebar-link"><i class="bi bi-building"></i>Companies</a>
<a href="{{ route('admin.candidates') }}" class="sidebar-link"><i class="bi bi-people"></i>Candidates</a>
<a href="#" class="sidebar-link"><i class="bi bi-file-earmark-check"></i>Applications</a>
<div class="nav-section-label">Content</div>
<a href="#" class="sidebar-link"><i class="bi bi-flag"></i>Reports<span class="badge bg-danger ms-auto rounded-pill" style="font-size:0.68rem">3</span></a>
<a href="#" class="sidebar-link"><i class="bi bi-star"></i>Reviews</a>
<div class="nav-section-label">System</div>
<a href="#" class="sidebar-link"><i class="bi bi-gear"></i>Settings</a>
<a href="#" class="sidebar-link"><i class="bi bi-bar-chart"></i>Analytics</a>
<a href="#" class="sidebar-link"><i class="bi bi-envelope"></i>Emails</a>
@endsection

@section('content')

<!-- Stats -->
<div class="row g-3 mb-4">
    @foreach([['blue','bi-briefcase','Total Jobs','4,280','bi-arrow-up up','+142 this week'],['amber','bi-building','Companies','1,204','bi-arrow-up up','+18 this week'],['green','bi-people','Candidates','52,840','bi-arrow-up up','+680 this week'],['purple','bi-file-earmark-text','Applications','18,640','bi-arrow-up up','+1.2K this week'],['red','bi-flag','Reports','3','bi-dash-lg','Pending review'],['blue','bi-cash-stack','Revenue','$24,600','bi-arrow-up up','+12% this month']] as $stat)
    <div class="col-6 col-lg-2">
        <div class="stat-card flex-column text-center py-3">
            <div class="stat-icon {{ $stat[0] }} mx-auto mb-2"><i class="bi {{ $stat[1] }}"></i></div>
            <div class="stat-val">{{ $stat[3] }}</div>
            <div class="stat-lbl">{{ $stat[2] }}</div>
            <div class="stat-change {{ str_contains($stat[5], '+') ? 'up' : '' }}" style="font-size:0.72rem;margin-top:4px">{{ $stat[5] }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-4">
    <!-- Recent Jobs -->
    <div class="col-lg-8">
        <div class="dash-card">
            <div class="dash-card-title">
                Recent Jobs
                <a href="{{ route('admin.jobs') }}" class="btn btn-outline-primary btn-sm">Manage All</a>
            </div>
            <div class="table-responsive">
                <table class="jn-table w-100">
                    <thead>
                        <tr>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th>Category</th>
                            <th>Applied</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $adminJobs = [
                            ['title'=>'Sr. Engineer','company'=>'TechNova','category'=>'Tech','applicants'=>34,'status'=>'open','id'=>1],
                            ['title'=>'Product Designer','company'=>'CreativeHub','category'=>'Design','applicants'=>22,'status'=>'open','id'=>2],
                            ['title'=>'Data Scientist','company'=>'DataBridge','category'=>'Tech','applicants'=>18,'status'=>'pending','id'=>3],
                            ['title'=>'CFO','company'=>'FinanceCo','category'=>'Finance','applicants'=>6,'status'=>'open','id'=>4],
                            ['title'=>'Nurse Practitioner','company'=>'HealthPlus','category'=>'Healthcare','applicants'=>14,'status'=>'closed','id'=>5],
                        ];
                        $adminJobsList = isset($jobs) ? $jobs : $adminJobs;
                        @endphp
                        @foreach($adminJobsList as $job)
                        @php $j = is_array($job) ? $job : $job->toArray(); @endphp
                        <tr>
                            <td><span class="fw-semibold" style="font-size:0.88rem">{{ $j['title'] }}</span></td>
                            <td><span style="font-size:0.85rem;color:var(--text-muted)">{{ $j['company'] }}</span></td>
                            <td><span class="job-tag" style="font-size:0.72rem">{{ $j['category'] }}</span></td>
                            <td><strong>{{ $j['applicants'] }}</strong></td>
                            <td><span class="badge-status badge-{{ $j['status'] }}">{{ ucfirst($j['status']) }}</span></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="#" class="btn btn-outline-primary btn-sm px-2 py-1" style="font-size:0.72rem"><i class="bi bi-eye"></i></a>
                                    <form action="#" method="POST" class="d-inline">@csrf @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm px-2 py-1" style="font-size:0.72rem"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div class="col-lg-4">
        <!-- Recent Registrations -->
        <div class="dash-card mb-4">
            <div class="dash-card-title">New Registrations</div>
            @foreach([['TechNova Inc.','Company','Feb 22'],['Alex Johnson','Candidate','Feb 22'],['Sarah Kim','Candidate','Feb 21'],['BuildCo','Company','Feb 21'],['Maria T.','Candidate','Feb 20']] as $reg)
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="user-avatar" style="background:{{ $reg[1]==='Company'?'var(--primary)':'#06b6d4' }}">{{ substr($reg[0],0,1) }}</div>
                <div class="flex-grow-1">
                    <div class="fw-semibold" style="font-size:0.85rem">{{ $reg[0] }}</div>
                    <div style="font-size:0.75rem;color:var(--text-muted)">
                        <span class="badge-status {{ $reg[1]==='Company'?'badge-approved':'badge-open' }}" style="font-size:0.68rem">{{ $reg[1] }}</span>
                    </div>
                </div>
                <div style="font-size:0.75rem;color:var(--text-light)">{{ $reg[2] }}</div>
            </div>
            @endforeach
        </div>

        <!-- Quick Admin Actions -->
        <div class="dash-card">
            <div class="dash-card-title">Quick Actions</div>
            <div class="d-grid gap-2">
                <a href="{{ route('admin.companies') }}" class="btn btn-outline-primary btn-sm text-start"><i class="bi bi-building me-2"></i>Manage Companies</a>
                <a href="{{ route('admin.candidates') }}" class="btn btn-outline-primary btn-sm text-start"><i class="bi bi-people me-2"></i>Manage Candidates</a>
                <a href="{{ route('admin.jobs') }}" class="btn btn-outline-primary btn-sm text-start"><i class="bi bi-briefcase me-2"></i>Manage Jobs</a>
                <a href="#" class="btn btn-outline-danger btn-sm text-start"><i class="bi bi-flag me-2"></i>Review Reports (3)</a>
            </div>
        </div>
    </div>
</div>

<!-- Companies Table -->
<div class="dash-card mt-4">
    <div class="dash-card-title">
        Recent Companies
        <a href="{{ route('admin.companies') }}" class="btn btn-outline-primary btn-sm">View All</a>
    </div>
    <div class="table-responsive">
        <table class="jn-table w-100">
            <thead><tr><th>Company</th><th>Industry</th><th>Active Jobs</th><th>Joined</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                @foreach([['TechNova Inc.','Technology',8,'Jan 2024','open'],['CreativeHub','Design',3,'Dec 2023','open'],['DataBridge Corp','Analytics',5,'Mar 2024','open'],['FinanceCo','Finance',2,'Feb 2024','pending'],['BuildCo LLC','Engineering',4,'Feb 2024','open']] as $comp)
                <tr>
                    <td><span class="fw-semibold" style="font-size:0.88rem">{{ $comp[0] }}</span></td>
                    <td><span style="font-size:0.85rem;color:var(--text-muted)">{{ $comp[1] }}</span></td>
                    <td><strong>{{ $comp[2] }}</strong></td>
                    <td><span style="font-size:0.82rem;color:var(--text-muted)">{{ $comp[3] }}</span></td>
                    <td><span class="badge-status badge-{{ $comp[4] }}">{{ ucfirst($comp[4]) }}</span></td>
                    <td>
                        <a href="#" class="btn btn-outline-primary btn-sm px-2 py-1" style="font-size:0.72rem"><i class="bi bi-eye"></i></a>
                        <a href="#" class="btn btn-outline-danger btn-sm px-2 py-1 ms-1" style="font-size:0.72rem"><i class="bi bi-ban"></i></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
