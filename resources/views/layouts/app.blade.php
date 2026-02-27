<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'JobNest – Find Your Dream Job')</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @stack('styles')
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg jn-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <span class="brand-icon"><i class="bi bi-briefcase-fill"></i></span>
            Job<span class="brand-accent">Nest</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('jobs.index') }}">Browse Jobs</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Companies</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                @auth
                    @if(auth()->user()->role === 'candidate')
                        <a href="{{ route('candidate.dashboard') }}" class="btn btn-outline-primary btn-sm">Dashboard</a>
                    @elseif(auth()->user()->role === 'company')
                        <a href="{{ route('company.dashboard') }}" class="btn btn-outline-primary btn-sm">Dashboard</a>
                    @elseif(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-sm">Admin</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm">Logout</button>
                    </form>
                @else
                    <div class="dropdown">
                        <button class="btn btn-outline-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown">Login</button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('candidate.login') }}"><i class="bi bi-person me-2"></i>Candidate Login</a></li>
                            <li><a class="dropdown-item" href="{{ route('company.login') }}"><i class="bi bi-building me-2"></i>Company Login</a></li>
                        </ul>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown">Register</button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('candidate.register') }}"><i class="bi bi-person-plus me-2"></i>Job Seeker</a></li>
                            <li><a class="dropdown-item" href="{{ route('company.register') }}"><i class="bi bi-building-add me-2"></i>Employer</a></li>
                        </ul>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>

@yield('content')

<!-- Footer -->
<footer class="jn-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="footer-brand mb-3">
                    <i class="bi bi-briefcase-fill me-2"></i>Job<span class="brand-accent">Nest</span>
                </div>
                <p class="footer-desc">Connecting talented professionals with world-class companies. Find your next opportunity today.</p>
                <div class="social-links mt-3">
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-linkedin"></i></a>
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-6">
                <h6 class="footer-heading">For Job Seekers</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('jobs.index') }}">Browse Jobs</a></li>
                    <li><a href="{{ route('candidate.register') }}">Create Account</a></li>
                    <li><a href="#">Career Advice</a></li>
                    <li><a href="#">Resume Tips</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-6">
                <h6 class="footer-heading">For Employers</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('company.register') }}">Post a Job</a></li>
                    <li><a href="#">Browse Candidates</a></li>
                    <li><a href="#">Pricing</a></li>
                    <li><a href="#">Resources</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-6">
                <h6 class="footer-heading">Company</h6>
                <ul class="footer-links">
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Press</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-6">
                <h6 class="footer-heading">Legal</h6>
                <ul class="footer-links">
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Use</a></li>
                    <li><a href="#">Cookie Policy</a></li>
                </ul>
            </div>
        </div>
        <hr class="footer-divider">
        <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center">
            <p class="mb-0">© {{ date('Y') }} JobNest. All rights reserved.</p>
            <p class="mb-0 text-muted">Built with <i class="bi bi-heart-fill text-danger"></i> using Laravel 12</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
