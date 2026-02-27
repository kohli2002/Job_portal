@extends('layouts.dashboard')
@section('title', 'Settings – JobNest')
@section('page-title', 'Settings')

@section('sidebar-nav')
    @include('partials.candidate-sidebar')
@endsection

@section('content')

<div class="dash-page-header">
    <div>
        <div class="dash-page-title">Settings</div>
        <div class="dash-breadcrumb">
            <a href="{{ route('candidate.dashboard') }}">Dashboard</a>
            <span class="mx-1">›</span> Settings
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">

        {{-- ── Notification Settings ─────────────────────────────────────── --}}
        <div class="dash-card mb-4">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                <div style="width:44px;height:44px;border-radius:12px;background:#eff6ff;display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:1.2rem;flex-shrink:0">
                    <i class="bi bi-bell"></i>
                </div>
                <div>
                    <h6 class="font-display fw-bold mb-0">Notifications</h6>
                    <p class="mb-0" style="font-size:.82rem;color:var(--text-muted)">Choose what you want to be notified about.</p>
                </div>
            </div>

            <form action="{{ route('candidate.settings.save') }}" method="POST" id="notifForm">
                @csrf

                @php
                    $toggles = [
                        ['notify_application_update',   'Application Status Updates',    'Get notified when a company changes your application status.',     'bi-send'],
                        ['notify_new_messages',         'New Messages',                  'Receive alerts when a recruiter sends you a message.',             'bi-chat-dots'],
                        ['notify_job_recommendations',  'Job Recommendations',           'Weekly personalised job suggestions based on your profile.',       'bi-stars'],
                    ];
                @endphp

                @foreach($toggles as [$key, $label, $desc, $icon])
                <div class="d-flex align-items-center justify-content-between py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div class="d-flex gap-3 align-items-center">
                        <div style="width:38px;height:38px;border-radius:10px;background:var(--bg-light);display:flex;align-items:center;justify-content:center;color:var(--primary);flex-shrink:0">
                            <i class="bi {{ $icon }}"></i>
                        </div>
                        <div>
                            <div class="fw-semibold" style="font-size:.9rem">{{ $label }}</div>
                            <div style="font-size:.78rem;color:var(--text-muted)">{{ $desc }}</div>
                        </div>
                    </div>
                    <div class="form-check form-switch mb-0 ms-3">
                        <input class="form-check-input" type="checkbox"
                               name="{{ $key }}" value="1" role="switch"
                               style="width:2.8rem;height:1.4rem;cursor:pointer"
                               {{ ($prefs[$key] ?? true) ? 'checked' : '' }}>
                    </div>
                </div>
                @endforeach

                <div class="pt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle me-2"></i>Save Notifications
                    </button>
                </div>
            </form>
        </div>

        {{-- ── Privacy Settings ──────────────────────────────────────────── --}}
        <div class="dash-card mb-4">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                <div style="width:44px;height:44px;border-radius:12px;background:#f0fdf4;display:flex;align-items:center;justify-content:center;color:#16a34a;font-size:1.2rem;flex-shrink:0">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div>
                    <h6 class="font-display fw-bold mb-0">Privacy</h6>
                    <p class="mb-0" style="font-size:.82rem;color:var(--text-muted)">Control who can see your profile and resume.</p>
                </div>
            </div>

            <form action="{{ route('candidate.settings.save') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label fw-semibold">Profile Visibility</label>
                    <div class="row g-2 mt-1">
                        @foreach([
                            'public'         => ['Everyone',        'Any recruiter or visitor can view your profile.',  'bi-globe'],
                            'companies_only' => ['Companies Only',  'Only registered companies can see your profile.',  'bi-building'],
                            'private'        => ['Private',         'Your profile is hidden from all searches.',        'bi-lock'],
                        ] as $val => [$label, $desc, $icon])
                        <div class="col-md-4">
                            <label class="d-block" style="cursor:pointer">
                                <input type="radio" name="profile_visibility" value="{{ $val }}" class="d-none vis-radio"
                                       {{ ($prefs['profile_visibility'] ?? 'public') === $val ? 'checked' : '' }}>
                                <div class="p-3 rounded-3 border text-center vis-card {{ ($prefs['profile_visibility'] ?? 'public') === $val ? 'vis-active' : '' }}"
                                     style="transition:all .2s;border-color:var(--border);cursor:pointer">
                                    <i class="bi {{ $icon }} d-block mb-1" style="font-size:1.3rem;color:var(--primary)"></i>
                                    <div class="fw-semibold" style="font-size:.85rem">{{ $label }}</div>
                                    <div style="font-size:.72rem;color:var(--text-muted)">{{ $desc }}</div>
                                </div>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between p-3 rounded-3 mb-4"
                     style="background:var(--bg-light);border:1px solid var(--border)">
                    <div>
                        <div class="fw-semibold" style="font-size:.9rem"><i class="bi bi-file-earmark-text me-2 text-primary"></i>Show Resume to Recruiters</div>
                        <div style="font-size:.78rem;color:var(--text-muted)">Allow companies to download your resume directly from your profile.</div>
                    </div>
                    <div class="form-check form-switch mb-0 ms-3">
                        <input class="form-check-input" type="checkbox" name="show_resume" value="1" role="switch"
                               style="width:2.8rem;height:1.4rem;cursor:pointer"
                               {{ ($prefs['show_resume'] ?? true) ? 'checked' : '' }}>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-shield-check me-2"></i>Save Privacy Settings
                </button>
            </form>
        </div>

        {{-- ── Account Info ──────────────────────────────────────────────── --}}
        <div class="dash-card mb-4">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                <div style="width:44px;height:44px;border-radius:12px;background:#fffbeb;display:flex;align-items:center;justify-content:center;color:#d97706;font-size:1.2rem;flex-shrink:0">
                    <i class="bi bi-person-gear"></i>
                </div>
                <div>
                    <h6 class="font-display fw-bold mb-0">Account</h6>
                    <p class="mb-0" style="font-size:.82rem;color:var(--text-muted)">Manage your login credentials.</p>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                <div>
                    <div class="fw-semibold" style="font-size:.9rem">Email Address</div>
                    <div style="font-size:.82rem;color:var(--text-muted)">{{ $user->email }}</div>
                </div>
                <span class="badge" style="background:#d1fae5;color:#065f46;font-size:.72rem">Verified</span>
            </div>

            <div class="d-flex align-items-center justify-content-between py-3">
                <div>
                    <div class="fw-semibold" style="font-size:.9rem">Password</div>
                    <div style="font-size:.82rem;color:var(--text-muted)">Last changed: {{ $user->updated_at->diffForHumans() }}</div>
                </div>
                <a href="{{ route('candidate.profile') }}#password" class="btn btn-outline-primary btn-sm">
                    Change Password
                </a>
            </div>
        </div>

        {{-- ── Danger Zone ───────────────────────────────────────────────── --}}
        <div class="dash-card" style="border:2px solid #fecaca">
            <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                <div style="width:44px;height:44px;border-radius:12px;background:#fef2f2;display:flex;align-items:center;justify-content:center;color:#dc2626;font-size:1.2rem;flex-shrink:0">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div>
                    <h6 class="font-display fw-bold mb-0" style="color:#dc2626">Danger Zone</h6>
                    <p class="mb-0" style="font-size:.82rem;color:var(--text-muted)">These actions are permanent and cannot be undone.</p>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <div class="fw-semibold" style="font-size:.9rem">Delete Account</div>
                    <div style="font-size:.78rem;color:var(--text-muted)">Permanently delete your account, applications, and all data.</div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger px-4" data-bs-toggle="modal" data-bs-target="#deleteModal">
                    <i class="bi bi-trash me-1"></i>Delete Account
                </button>
            </div>
        </div>

    </div>

    {{-- ── Right: Profile Summary ────────────────────────────────────────── --}}
    <div class="col-lg-4">
        <div class="dash-card mb-4 text-center">
            <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--accent));display:flex;align-items:center;justify-content:center;margin:0 auto 12px;color:#fff;font-size:1.8rem;font-family:var(--font-display);font-weight:800">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="fw-bold font-display" style="font-size:1rem">{{ $user->name }}</div>
            <div style="font-size:.82rem;color:var(--text-muted);margin-bottom:4px">{{ $user->email }}</div>
            @if($user->category)
            <span class="job-tag">{{ $user->category }}</span>
            @endif
            <div class="mt-3 pt-3 border-top">
                <div class="d-flex justify-content-around text-center">
                    <div>
                        <div class="fw-bold text-primary" style="font-size:1.2rem">{{ $user->applications()->count() }}</div>
                        <div style="font-size:.72rem;color:var(--text-muted)">Applied</div>
                    </div>
                    <div>
                        <div class="fw-bold text-primary" style="font-size:1.2rem">{{ $user->savedJobs()->count() }}</div>
                        <div style="font-size:.72rem;color:var(--text-muted)">Saved</div>
                    </div>
                    <div>
                        <div class="fw-bold text-primary" style="font-size:1.2rem">{{ $user->profileCompletion() }}%</div>
                        <div style="font-size:.72rem;color:var(--text-muted)">Profile</div>
                    </div>
                </div>
            </div>
            <a href="{{ route('candidate.profile') }}" class="btn btn-outline-primary btn-sm w-100 mt-3">
                <i class="bi bi-pencil me-1"></i>Edit Profile
            </a>
        </div>

        {{-- Quick links --}}
        <div class="dash-card">
            <div class="fw-semibold font-display mb-3" style="font-size:.9rem">Quick Links</div>
            <div class="d-grid gap-2">
                <a href="{{ route('candidate.job-alerts') }}" class="btn btn-outline-primary btn-sm text-start">
                    <i class="bi bi-bell me-2"></i>Manage Job Alerts
                </a>
                <a href="{{ route('candidate.applications') }}" class="btn btn-outline-secondary btn-sm text-start">
                    <i class="bi bi-send me-2"></i>My Applications
                </a>
                <a href="{{ route('candidate.saved-jobs') }}" class="btn btn-outline-secondary btn-sm text-start">
                    <i class="bi bi-bookmark me-2"></i>Saved Jobs
                </a>
            </div>
        </div>
    </div>

</div>

{{-- ── Delete Account Modal ─────────────────────────────────────────────── --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:var(--radius-lg);border:none">
            <div class="modal-header border-0" style="background:#fef2f2;border-radius:var(--radius-lg) var(--radius-lg) 0 0">
                <h6 class="modal-title font-display fw-bold" style="color:#dc2626">
                    <i class="bi bi-exclamation-triangle me-2"></i>Delete Your Account
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p style="font-size:.9rem;color:var(--text-mid)">
                    This will permanently delete your account including all applications, saved jobs, and profile data.
                    <strong>This cannot be undone.</strong>
                </p>

                <form action="{{ route('candidate.delete-account') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Your Password</label>
                        <input type="password" name="confirm_password"
                               class="form-control @error('confirm_password') is-invalid @enderror"
                               placeholder="Enter your current password" required>
                        @error('confirm_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Type <code style="background:#fef2f2;color:#dc2626;padding:2px 6px;border-radius:4px">DELETE</code> to confirm
                        </label>
                        <input type="text" name="confirm_text" class="form-control"
                               placeholder="DELETE" required pattern="DELETE">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary flex-fill" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger flex-fill">
                            <i class="bi bi-trash me-1"></i>Delete My Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Visibility card selection
document.querySelectorAll('.vis-radio').forEach(radio => {
    radio.addEventListener('change', () => {
        document.querySelectorAll('.vis-card').forEach(c => {
            c.classList.remove('vis-active');
            c.style.borderColor = 'var(--border)';
            c.style.background  = '';
        });
        const card = radio.nextElementSibling;
        card.classList.add('vis-active');
        card.style.borderColor = 'var(--primary)';
        card.style.background  = 'var(--primary-xlight)';
    });
});
// Init
document.querySelectorAll('.vis-radio:checked').forEach(r => {
    const card = r.nextElementSibling;
    card.style.borderColor = 'var(--primary)';
    card.style.background  = 'var(--primary-xlight)';
});
</script>
@endpush
