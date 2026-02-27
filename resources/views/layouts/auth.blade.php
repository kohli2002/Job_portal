<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'JobNest')</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
</head>
<body class="auth-body">
<div class="auth-wrapper">
    <div class="auth-left">
        <div class="auth-left-content">
            <a href="{{ url('/') }}" class="auth-logo">
                <i class="bi bi-briefcase-fill"></i> Job<span>Nest</span>
            </a>
            <h2 class="auth-tagline">Your career journey starts here.</h2>
            <p class="auth-sub">Join thousands of professionals finding their dream roles every day.</p>
            <div class="auth-stats">
                <div class="auth-stat"><span class="stat-num">50K+</span><span class="stat-label">Jobs Posted</span></div>
                <div class="auth-stat"><span class="stat-num">12K+</span><span class="stat-label">Companies</span></div>
                <div class="auth-stat"><span class="stat-num">200K+</span><span class="stat-label">Candidates</span></div>
            </div>
            <div class="auth-decoration">
                <div class="deco-circle c1"></div>
                <div class="deco-circle c2"></div>
                <div class="deco-circle c3"></div>
            </div>
        </div>
    </div>
    <div class="auth-right">
        <div class="auth-card">
            @yield('content')
        </div>
        <p class="auth-footer-link">
            <a href="{{ url('/') }}"><i class="bi bi-arrow-left me-1"></i>Back to Home</a>
        </p>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
