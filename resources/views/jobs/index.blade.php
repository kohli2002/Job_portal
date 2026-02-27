@extends('layouts.app')
@section('title', 'Browse Jobs – JobNest')

@section('content')

<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item active">Jobs</li>
            </ol>
        </nav>
        <h1>Browse Open Positions</h1>
        <p>{{ $jobs->total() ?? '50,000+' }} jobs available right now</p>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <!-- Search bar -->
        <form method="GET" action="{{ route('jobs.index') }}" class="mb-4">
            <div class="hero-search-box" style="max-width:100%;box-shadow:var(--shadow-sm)">
                <i class="bi bi-search text-muted"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Job title or keyword...">
                <div class="divider"></div>
                <i class="bi bi-geo-alt text-muted"></i>
                <input type="text" name="location" value="{{ request('location') }}" placeholder="Location" style="max-width:140px">
                <div class="divider"></div>
                <select name="type" class="border-0 outline-none" style="outline:none;font-family:var(--font-body);font-size:0.9rem;color:var(--text-mid);background:transparent">
                    <option value="">Job Type</option>
                    <option value="full-time" {{ request('type')=='full-time'?'selected':'' }}>Full-time</option>
                    <option value="part-time" {{ request('type')=='part-time'?'selected':'' }}>Part-time</option>
                    <option value="contract" {{ request('type')=='contract'?'selected':'' }}>Contract</option>
                    <option value="remote" {{ request('type')=='remote'?'selected':'' }}>Remote</option>
                </select>
                <button type="submit" class="btn btn-primary px-4 py-2 rounded-3">Search Jobs</button>
            </div>
        </form>

        <div class="row g-4">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="filter-sidebar">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="filter-title mb-0">Filters</h6>
                        <a href="{{ route('jobs.index') }}" class="text-muted" style="font-size:0.82rem">Clear all</a>
                    </div>

                    <div class="mb-4">
                        <div class="filter-title">Job Type</div>
                        @foreach(['Full-time','Part-time','Contract','Freelance','Remote'] as $type)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" value="{{ strtolower(str_replace(' ','-',$type)) }}" id="type_{{ $loop->index }}" name="type[]" {{ in_array(strtolower(str_replace(' ','-',$type)), (array)request('type')) ? 'checked' : '' }}>
                            <label class="form-check-label" for="type_{{ $loop->index }}" style="font-size:0.9rem">{{ $type }}</label>
                        </div>
                        @endforeach
                    </div>

                    <div class="mb-4">
                        <div class="filter-title">Experience Level</div>
                        @foreach(['Entry Level','Mid Level','Senior Level','Executive'] as $exp)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" value="{{ strtolower(str_replace(' ','-',$exp)) }}" id="exp_{{ $loop->index }}">
                            <label class="form-check-label" for="exp_{{ $loop->index }}" style="font-size:0.9rem">{{ $exp }}</label>
                        </div>
                        @endforeach
                    </div>

                    <div class="mb-4">
                        <div class="filter-title">Salary Range</div>
                        <input type="range" class="form-range" min="0" max="200" value="100" id="salaryRange">
                        <div class="d-flex justify-content-between" style="font-size:0.8rem;color:var(--text-muted)">
                            <span>$0</span><span id="salaryVal">$100K+</span>
                        </div>
                    </div>

                    <div class="mb-2">
                        <div class="filter-title">Category</div>
                        @foreach(['Technology','Design','Marketing','Finance','Healthcare','Education'] as $cat)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="cat_{{ $loop->index }}" {{ request('category')==$cat ? 'checked' : '' }}>
                            <label class="form-check-label" for="cat_{{ $loop->index }}" style="font-size:0.9rem">{{ $cat }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Jobs Grid -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <p class="mb-0 text-muted" style="font-size:0.9rem">
                        Showing <strong>{{ isset($jobs) ? $jobs->count() : 12 }}</strong> of <strong>{{ isset($jobs) ? $jobs->total() : '50,240' }}</strong> jobs
                    </p>
                    <select class="form-select form-select-sm" style="width:auto">
                        <option>Most Relevant</option>
                        <option>Newest First</option>
                        <option>Salary: High to Low</option>
                        <option>Salary: Low to High</option>
                    </select>
                </div>

                @if(isset($jobs) && $jobs->isEmpty())
                    <div class="text-center py-5">
                        <i class="bi bi-search" style="font-size:3rem;color:var(--text-light)"></i>
                        <h5 class="mt-3 font-display">No jobs found</h5>
                        <p class="text-muted">Try different keywords or filters.</p>
                    </div>
                @else
                    <div class="row g-3">
                        @php
                        $staticJobs = [
                            ['id'=>1,'title'=>'Senior Full-Stack Engineer','company'=>'TechNova Inc.','location'=>'San Francisco, CA','type'=>'Full-time','salary'=>'$120K–$160K','icon'=>'bi-code-slash','days'=>2,'category'=>'Technology'],
                            ['id'=>2,'title'=>'Product Designer (UX/UI)','company'=>'CreativeHub','location'=>'Remote','type'=>'Remote','salary'=>'$90K–$120K','icon'=>'bi-palette','days'=>1,'category'=>'Design'],
                            ['id'=>3,'title'=>'Data Scientist','company'=>'DataBridge','location'=>'New York, NY','type'=>'Full-time','salary'=>'$110K–$145K','icon'=>'bi-bar-chart','days'=>3,'category'=>'Technology'],
                            ['id'=>4,'title'=>'DevOps Engineer','company'=>'CloudSys','location'=>'Austin, TX','type'=>'Contract','salary'=>'$130K–$170K','icon'=>'bi-cloud','days'=>1,'category'=>'Technology'],
                            ['id'=>5,'title'=>'Marketing Manager','company'=>'BrandVibe','location'=>'Chicago, IL','type'=>'Full-time','salary'=>'$75K–$95K','icon'=>'bi-megaphone','days'=>4,'category'=>'Marketing'],
                            ['id'=>6,'title'=>'iOS Developer','company'=>'AppMakers','location'=>'Remote','type'=>'Remote','salary'=>'$85K–$110K','icon'=>'bi-phone','days'=>2,'category'=>'Technology'],
                            ['id'=>7,'title'=>'Financial Analyst','company'=>'InvestCorp','location'=>'Boston, MA','type'=>'Full-time','salary'=>'$80K–$105K','icon'=>'bi-graph-up','days'=>5,'category'=>'Finance'],
                            ['id'=>8,'title'=>'Content Strategist','company'=>'MediaFlow','location'=>'Los Angeles, CA','type'=>'Part-time','salary'=>'$55K–$70K','icon'=>'bi-file-text','days'=>3,'category'=>'Marketing'],
                            ['id'=>9,'title'=>'Cybersecurity Analyst','company'=>'SecureNet','location'=>'Washington, DC','type'=>'Full-time','salary'=>'$100K–$135K','icon'=>'bi-shield-lock','days'=>1,'category'=>'Technology'],
                        ];
                        $listJobs = isset($jobs) ? $jobs : $staticJobs;
                        @endphp

                        @foreach($listJobs as $job)
                        @php $j = is_array($job) ? $job : $job->toArray(); @endphp
                        <div class="col-12 col-md-6">
                            <a href="{{ route('jobs.show', $j['id']) }}" class="job-card">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="job-card-logo flex-shrink-0"><i class="bi {{ $j['icon'] ?? 'bi-briefcase' }}"></i></div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="job-title mb-1">{{ $j['title'] }}</div>
                                            <span class="job-tag {{ $j['type']==='Remote' ? 'green' : '' }} flex-shrink-0 ms-2">{{ $j['type'] }}</span>
                                        </div>
                                        <div class="job-company">{{ $job->company->name ?? 'Company' }}</div>
                                        <div class="job-tags">
                                            <span class="job-tag"><i class="bi bi-geo-alt me-1"></i>{{ $j['location'] }}</span>
                                            <span class="job-tag">{{ $j['category'] }}</span>
                                        </div>
                                        <div class="job-card-footer">
                                            <span class="job-salary">{{ $job->salary_range }}</span>
                                           <span class="job-date">
                                                {{ \Carbon\Carbon::parse($job->created_at)->diffForHumans() }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    @if(isset($jobs) && $jobs->hasPages())
                    <div class="mt-5 d-flex justify-content-center">
                        {{ $jobs->withQueryString()->links() }}
                    </div>
                    @else
                    <div class="mt-4 d-flex justify-content-center">
                        <nav>
                            <ul class="pagination">
                                <li class="page-item disabled"><a class="page-link" href="#">&laquo;</a></li>
                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
                            </ul>
                        </nav>
                    </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</section>

@endsection
@push('scripts')
<script>
const slider = document.getElementById('salaryRange');
const val = document.getElementById('salaryVal');
if(slider) slider.addEventListener('input', () => val.textContent = '$'+slider.value+'K+');
</script>
@endpush
