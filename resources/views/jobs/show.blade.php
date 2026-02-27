@extends('layouts.app')
@section('title', ($job->title ?? 'Senior Full-Stack Engineer') . ' – JobNest')

@section('content')

<div class="job-detail-hero">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('jobs.index') }}">Jobs</a></li>
                <li class="breadcrumb-item active">{{ $job->title ?? 'Senior Full-Stack Engineer' }}</li>
            </ol>
        </nav>
        <div class="d-flex align-items-start gap-4 flex-wrap">
            <div class="detail-company-logo flex-shrink-0">
                <i class="bi bi-code-slash"></i>
            </div>
            <div class="flex-grow-1">
                <h1 class="detail-title">{{ $job->title ?? 'Senior Full-Stack Engineer' }}</h1>
                <div class="detail-meta mb-4">
                    <span><i class="bi bi-building"></i> {{ $job->company->name ?? 'TechNova Inc.' }}</span>
                    <span><i class="bi bi-geo-alt"></i> {{ $job->location ?? 'San Francisco, CA' }}</span>
                    <span><i class="bi bi-briefcase"></i> {{ $job->type ?? 'Full-time' }}</span>
                    <span><i class="bi bi-cash-stack"></i> {{ $job->salary_range ?? '$120K – $160K' }}</span>
                    <span><i class="bi bi-clock"></i> Posted 2 days ago</span>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <span class="badge-status badge-open">● Actively Hiring</span>
                    <span class="job-tag">Technology</span>
                    <span class="job-tag">Remote-friendly</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="job-detail-body">
    <div class="container">
        <div class="row g-4">
            <!-- Main Content -->
            <div class="col-lg-8">
                <div class="info-card">
                    <h5>Job Overview</h5>
                    <div class="row g-3 mb-4">
                        @foreach([['bi-calendar3','Posted Date','February 22, 2026'],['bi-alarm','Application Deadline','March 22, 2026'],['bi-person-workspace','Experience','5+ Years'],['bi-mortarboard','Education','Bachelor\'s Degree'],['bi-people','Team Size','20-50 employees'],['bi-globe','Work Mode','Hybrid']] as $item)
                        <div class="col-6 col-md-4">
                            <div style="padding:14px;background:var(--bg-light);border-radius:10px">
                                <i class="bi {{ $item[0] }} text-primary mb-2 d-block"></i>
                                <div style="font-size:0.75rem;color:var(--text-muted);margin-bottom:2px">{{ $item[1] }}</div>
                                <div style="font-weight:600;font-size:0.88rem;color:var(--text-dark)">{{ $item[2] }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <h5>Job Description</h5>
                    <p style="color:var(--text-mid);line-height:1.8">{{ $job->description ?? 'We are looking for a talented Senior Full-Stack Engineer to join our growing engineering team. You will work on challenging problems, build scalable systems, and collaborate with cross-functional teams to deliver exceptional user experiences.' }}</p>
                    <p style="color:var(--text-mid);line-height:1.8">This is a unique opportunity to work with cutting-edge technologies in a fast-paced environment where your contributions directly impact millions of users worldwide.</p>

                    <h5 class="mt-4">Key Responsibilities</h5>
                    <ul style="color:var(--text-mid);line-height:2">
                        <li>Design, develop, and maintain high-quality web applications using React and Laravel</li>
                        <li>Collaborate with product managers and designers to define and implement features</li>
                        <li>Write clean, maintainable, and well-tested code following best practices</li>
                        <li>Participate in code reviews and mentor junior developers</li>
                        <li>Optimize application performance and scalability</li>
                        <li>Troubleshoot, debug, and resolve technical issues</li>
                    </ul>

                    <h5 class="mt-4">Requirements</h5>
                    <ul style="color:var(--text-mid);line-height:2">
                        <li>5+ years of experience in full-stack web development</li>
                        <li>Proficiency in React.js, Laravel/PHP, and MySQL</li>
                        <li>Experience with REST APIs and GraphQL</li>
                        <li>Solid understanding of software design patterns and architecture</li>
                        <li>Experience with cloud platforms (AWS, GCP, or Azure)</li>
                        <li>Excellent problem-solving and communication skills</li>
                    </ul>

                    <h5 class="mt-4">Nice to Have</h5>
                    <ul style="color:var(--text-mid);line-height:2">
                        <li>Experience with Docker and Kubernetes</li>
                        <li>Knowledge of CI/CD pipelines</li>
                        <li>Contributions to open-source projects</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h5>Benefits & Perks</h5>
                    <div class="row g-3">
                        @foreach(['Health & Dental Insurance','401(k) with Matching','Flexible Remote Work','$5K Learning Budget','Unlimited PTO','Stock Options','Home Office Stipend','Team Retreats'] as $benefit)
                        <div class="col-6">
                            <div class="d-flex align-items-center gap-2" style="font-size:0.9rem">
                                <i class="bi bi-check-circle-fill text-primary"></i>
                                <span style="color:var(--text-mid)">{{ $benefit }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="info-card">
                    <h5>About the Company</h5>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div style="width:56px;height:56px;border-radius:14px;background:var(--primary-xlight);display:flex;align-items:center;justify-content:center;font-size:1.6rem;color:var(--primary)">
                            <i class="bi bi-lightning-fill"></i>
                        </div>
                        <div>
                            <h6 class="font-display fw-bold mb-1">TechNova Inc.</h6>
                            <p class="text-muted mb-0" style="font-size:0.85rem">SaaS · 201-500 employees · San Francisco, CA</p>
                        </div>
                    </div>
                    <p style="color:var(--text-mid);line-height:1.8">TechNova is a leading cloud software company building next-generation tools for distributed teams. We're backed by top-tier investors and on a mission to transform how the world works.</p>
                    <a href="#" class="btn btn-outline-primary btn-sm">View Company Profile <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="apply-card">
                    <div class="text-center mb-4">
                        <div class="job-salary" style="font-size:1.6rem">$120K – $160K</div>
                        <div class="text-muted" style="font-size:0.85rem">per year · Full-time</div>
                    </div>
                    @auth
                        @if(auth()->user()->role === 'candidate')
                        <form action="{{ route('jobs.apply', $job->id ?? 1) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="job_id" value="{{ $job->id ?? 1 }}">
                            <div class="mb-3">
                                <label class="form-label">Cover Letter</label>
                                <textarea class="form-control" name="cover_letter" rows="4" placeholder="Briefly describe why you're a great fit..."></textarea>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Resume / CV</label>
                                <input type="file" class="form-control" name="resume" accept=".pdf,.doc,.docx">
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold">Apply Now <i class="bi bi-arrow-right ms-1"></i></button>
                        </form>
                        @else
                        <p class="text-center text-muted">Only candidates can apply for jobs.</p>
                        @endif
                    @else
                    <a href="{{ route('candidate.login') }}" class="btn btn-primary w-100 py-3 fw-bold mb-3">Login to Apply <i class="bi bi-arrow-right ms-1"></i></a>
                    <p class="text-center text-muted mb-0" style="font-size:0.85rem">Don't have an account? <a href="{{ route('candidate.register') }}" class="auth-link">Register free</a></p>
                    @endauth

                    <hr class="my-4">
                    <div class="d-flex gap-2">
                        {{-- Save / Unsave (candidates only) --}}
                        @auth
                            @if(auth()->user()->isCandidate())
                            @php $isSaved = $job->savedByUsers()->where('user_id', auth()->id())->exists(); @endphp
                            <form action="{{ route('jobs.save', $job->id ?? 1) }}" method="POST" class="flex-fill">
                                @csrf
                                <button type="submit" class="btn btn-sm w-100 {{ $isSaved ? 'btn-warning' : 'btn-outline-secondary' }}">
                                    <i class="bi bi-bookmark{{ $isSaved ? '-fill' : '' }} me-1"></i>
                                    {{ $isSaved ? 'Saved' : 'Save Job' }}
                                </button>
                            </form>
                            @endif
                        @endauth
                        <button class="btn btn-outline-secondary flex-fill btn-sm"><i class="bi bi-share me-1"></i>Share</button>
                    </div>
                </div>

                <div class="info-card mt-4">
                    <h6 class="font-display fw-bold mb-3">Quick Info</h6>
                    @foreach([['bi-geo-alt','Location','San Francisco, CA'],['bi-briefcase','Job Type','Full-time'],['bi-calendar3','Posted','Feb 22, 2026'],['bi-people','Applicants','47 applied'],['bi-eye','Views','1,240 views']] as $info)
                    <div class="d-flex gap-3 mb-3">
                        <i class="bi {{ $info[0] }} text-primary mt-1"></i>
                        <div>
                            <div style="font-size:0.75rem;color:var(--text-muted)">{{ $info[1] }}</div>
                            <div style="font-weight:600;font-size:0.88rem">{{ $info[2] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="info-card mt-4">
                    <h6 class="font-display fw-bold mb-3">Skills Required</h6>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach(['React.js','Laravel','MySQL','REST API','AWS','Docker','Git','TypeScript'] as $skill)
                        <span class="job-tag">{{ $skill }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
