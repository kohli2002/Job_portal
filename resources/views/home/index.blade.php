@extends('layouts.app')
@section('title', 'JobNest – Find Your Dream Career')

@section('content')

<!-- Hero -->
<section class="jn-hero">
    <div class="container position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-up">
                <div class="hero-badge">
                    <span class="dot"></span>
                    Over 2,400 new jobs this week
                </div>
                <h1 class="hero-title">Find the Job<br>You'll <span>Love</span> Doing</h1>
                <p class="hero-sub">Discover opportunities that match your skills, ambitions, and lifestyle. Your next chapter starts here.</p>
                <form action="{{ route('jobs.index') }}" method="GET">
                    <div class="hero-search-box">
                        <i class="bi bi-search text-muted"></i>
                        <input type="text" name="q" placeholder="Job title, keyword, or company...">
                        <div class="divider"></div>
                        <i class="bi bi-geo-alt text-muted"></i>
                        <input type="text" name="location" placeholder="Location" style="max-width:130px">
                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-3">Search</button>
                    </div>
                </form>
                <div class="hero-stats">
                    <div>
                        <div class="hero-stat-num">50K+</div>
                        <div class="hero-stat-label">Active Jobs</div>
                    </div>
                    <div>
                        <div class="hero-stat-num">12K+</div>
                        <div class="hero-stat-label">Companies</div>
                    </div>
                    <div>
                        <div class="hero-stat-num">200K+</div>
                        <div class="hero-stat-label">Candidates</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <div class="hero-image-wrap text-center">
                    <div style="width:320px;height:340px;background:rgba(255,255,255,0.08);border-radius:24px;margin:0 auto;display:flex;align-items:center;justify-content:center;backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.15);">
                        <i class="bi bi-briefcase-fill text-white" style="font-size:6rem;opacity:0.3"></i>
                    </div>
                    <div class="hero-card-float card-1">
                        <div class="hcf-icon" style="background:#eff6ff;color:#1d4ed8"><i class="bi bi-check-circle-fill"></i></div>
                        <div>
                            <div style="font-weight:700;font-size:0.85rem;color:#0f172a">Offer Accepted!</div>
                            <div style="font-size:0.75rem;color:#64748b">Senior Developer @ TechCorp</div>
                        </div>
                    </div>
                    <div class="hero-card-float card-2">
                        <div class="hcf-icon" style="background:#f0fdf4;color:#16a34a"><i class="bi bi-graph-up-arrow"></i></div>
                        <div>
                            <div style="font-weight:700;font-size:0.85rem;color:#0f172a">$95K - $130K</div>
                            <div style="font-size:0.75rem;color:#64748b">Average Salary Range</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Company Strip -->
<div class="company-logo-strip">
    <div class="container">
        <p class="text-center text-muted mb-4" style="font-size:0.85rem;font-weight:600;letter-spacing:1px;text-transform:uppercase">Trusted by top companies</p>
        <div class="row row-cols-3 row-cols-md-6 align-items-center g-4 justify-content-center">
            @foreach(['Google','Microsoft','Amazon','Apple','Meta','Netflix'] as $c)
            <div class="col"><div class="logo-item">{{ $c }}</div></div>
            @endforeach
        </div>
    </div>
</div>

<!-- Job Categories -->
<section class="section-pad">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label">Explore by Category</div>
            <h2 class="section-title">Find Jobs in Every Field</h2>
            <p class="section-sub mx-auto">From tech to creative, finance to healthcare — browse thousands of open roles.</p>
        </div>
        <div class="row g-3">
            @php
            $cats = [
                ['icon'=>'bi-laptop','name'=>'Technology','count'=>'8,240'],
                ['icon'=>'bi-heart-pulse','name'=>'Healthcare','count'=>'4,120'],
                ['icon'=>'bi-graph-up','name'=>'Finance','count'=>'3,560'],
                ['icon'=>'bi-palette','name'=>'Design & Creative','count'=>'2,890'],
                ['icon'=>'bi-megaphone','name'=>'Marketing','count'=>'2,140'],
                ['icon'=>'bi-building','name'=>'Real Estate','count'=>'1,670'],
                ['icon'=>'bi-truck','name'=>'Logistics','count'=>'1,430'],
                ['icon'=>'bi-mortarboard','name'=>'Education','count'=>'1,820'],
            ];
            @endphp
            @foreach($cats as $cat)
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('jobs.index', ['category' => $cat['name']]) }}" class="cat-card text-decoration-none">
                    <div class="cat-icon text-primary"><i class="bi {{ $cat['icon'] }}"></i></div>
                    <div class="cat-name">{{ $cat['name'] }}</div>
                    <div class="cat-count">{{ $cat['count'] }} Jobs</div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Jobs -->
<section class="section-pad featured-bg">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5 flex-wrap gap-3">
            <div>
                <div class="section-label">Hot Right Now</div>
                <h2 class="section-title mb-0">Featured Jobs</h2>
            </div>
            <a href="{{ route('jobs.index') }}" class="btn btn-outline-primary">View All Jobs <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4">
            @php
            $jobs = [
                ['title'=>'Senior Full-Stack Engineer','company'=>'TechNova Inc.','location'=>'San Francisco, CA','type'=>'Full-time','salary'=>'$120K–$160K','icon'=>'bi-code-slash','days'=>2],
                ['title'=>'Product Designer (UX/UI)','company'=>'CreativeHub','location'=>'Remote','type'=>'Full-time','salary'=>'$90K–$120K','icon'=>'bi-palette','days'=>1],
                ['title'=>'Data Scientist','company'=>'DataBridge','location'=>'New York, NY','type'=>'Full-time','salary'=>'$110K–$145K','icon'=>'bi-bar-chart','days'=>3],
                ['title'=>'DevOps Engineer','company'=>'CloudSys','location'=>'Austin, TX','type'=>'Contract','salary'=>'$130K–$170K','icon'=>'bi-cloud','days'=>1],
                ['title'=>'Marketing Manager','company'=>'BrandVibe','location'=>'Chicago, IL','type'=>'Full-time','salary'=>'$75K–$95K','icon'=>'bi-megaphone','days'=>4],
                ['title'=>'iOS Developer','company'=>'AppMakers','location'=>'Remote','type'=>'Part-time','salary'=>'$85K–$110K','icon'=>'bi-phone','days'=>2],
            ];
            @endphp
            @foreach($jobs as $i => $job)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('jobs.show', $i + 1) }}" class="job-card">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="job-card-logo"><i class="bi {{ $job['icon'] }}"></i></div>
                        <span class="job-tag {{ $job['type'] === 'Remote' ? 'green' : '' }}">{{ $job['type'] }}</span>
                    </div>
                    <div class="job-title">{{ $job['title'] }}</div>
                    <div class="job-company"><i class="bi bi-building me-1"></i>{{ $job['company'] }}</div>
                    <div class="job-tags">
                        <span class="job-tag"><i class="bi bi-geo-alt me-1"></i>{{ $job['location'] }}</span>
                    </div>
                    <div class="job-card-footer">
                        <span class="job-salary">{{ $job['salary'] }}</span>
                        <span class="job-date">{{ $job['days'] }}d ago</span>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Stats -->
<section class="jn-stats">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-6 col-md-3"><div class="stat-item"><div class="stat-number">50K+</div><div class="stat-label">Jobs Posted</div></div></div>
            <div class="col-6 col-md-3"><div class="stat-item"><div class="stat-number">12K+</div><div class="stat-label">Companies Hiring</div></div></div>
            <div class="col-6 col-md-3"><div class="stat-item"><div class="stat-number">200K+</div><div class="stat-label">Registered Candidates</div></div></div>
            <div class="col-6 col-md-3"><div class="stat-item"><div class="stat-number">95%</div><div class="stat-label">Placement Rate</div></div></div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="section-pad">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label">Simple Process</div>
            <h2 class="section-title">How JobNest Works</h2>
        </div>
        <div class="row g-4">
            @foreach([['1','Create Account','Sign up as a job seeker or employer in just 2 minutes.','bi-person-plus'],['2','Search or Post','Browse thousands of jobs or post your open positions.','bi-search'],['3','Apply or Hire','Apply with one click or review top candidates instantly.','bi-lightning-charge']] as $step)
            <div class="col-md-4 text-center">
                <div class="d-inline-flex align-items-center justify-content-center mb-4" style="width:72px;height:72px;border-radius:50%;background:var(--primary-xlight);color:var(--primary);font-family:var(--font-display);font-weight:800;font-size:1.5rem;">{{ $step[0] }}</div>
                <h5 class="font-display fw-black">{{ $step[1] }}</h5>
                <p class="text-muted">{{ $step[2] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section-pad featured-bg">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label">Success Stories</div>
            <h2 class="section-title">What Our Users Say</h2>
        </div>
        <div class="row g-4">
            @foreach([['JobNest helped me land my dream role at a top tech company within 3 weeks!','Sarah K.','Senior Developer'],['We hired 12 amazing engineers using JobNest. The quality of candidates is outstanding.','James T.','CTO at TechCorp'],['The process was so smooth. Applied Monday, offer letter Friday. Incredible platform!','Maria L.','Product Manager']] as $t)
            <div class="col-md-4">
                <div class="testimonial-card">
                    <div class="testimonial-quote"><i class="bi bi-quote"></i></div>
                    <p class="testimonial-text">{{ $t[0] }}</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">{{ substr($t[1],0,1) }}</div>
                        <div><div class="author-name">{{ $t[1] }}</div><div class="author-role">{{ $t[2] }}</div></div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA -->
<section class="jn-cta">
    <div class="container position-relative" style="z-index:2">
        <h2 class="font-display fw-black text-white mb-3" style="font-size:2.4rem">Ready to Find Your Next Role?</h2>
        <p class="text-white mb-5" style="opacity:0.7;max-width:500px;margin:0 auto 2rem">Join over 200,000 professionals who found their perfect match on JobNest.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('candidate.register') }}" class="btn btn-light btn-lg px-5 fw-bold">Find a Job</a>
            <a href="{{ route('company.register') }}" class="btn btn-outline-light btn-lg px-5 fw-bold">Post a Job</a>
        </div>
    </div>
</section>

@endsection
