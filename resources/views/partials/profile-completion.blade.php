{{--
    Profile Completion Card Partial
    Usage: @include('partials.profile-completion', ['user' => $user])
    The $user must have profileCompletion() and missingProfileFields() methods.
--}}
@php
    $pct     = $user->profileCompletion();
    $missing = $user->missingProfileFields();
    $color   = $pct >= 80 ? '#22c55e' : ($pct >= 50 ? '#f59e0b' : '#ef4444');

    $allFields = [
        'name'     => ['label' => 'Full name',       'icon' => 'bi-person'],
        'email'    => ['label' => 'Email address',   'icon' => 'bi-envelope'],
        'phone'    => ['label' => 'Phone number',    'icon' => 'bi-telephone'],
        'category' => ['label' => 'Job category',   'icon' => 'bi-briefcase'],
        'resume'   => ['label' => 'Resume / CV',     'icon' => 'bi-file-earmark-text'],
        'skills'   => ['label' => 'Skills list',     'icon' => 'bi-stars'],
    ];
@endphp

<div class="dash-card mb-4">
    <div class="dash-card-title">
        Profile Strength
        <span class="fw-bold" style="color: {{ $color }}">{{ $pct }}%</span>
    </div>

    {{-- Circular indicator + bar --}}
    <div class="d-flex align-items-center gap-3 mb-4">
        {{-- Conic gradient circle --}}
        <div style="
            width: 80px; height: 80px; border-radius: 50%; flex-shrink: 0;
            background: conic-gradient({{ $color }} {{ $pct }}%, #e2e8f0 0);
            display: flex; align-items: center; justify-content: center; position: relative;
        ">
            <div style="
                position: absolute; inset: 8px; border-radius: 50%;
                background: #fff; display: flex; align-items: center;
                justify-content: center; flex-direction: column;
            ">
                <span style="font-family: var(--font-display); font-weight: 800; font-size: 1rem; color: var(--text-dark); line-height: 1">{{ $pct }}%</span>
                <span style="font-size: 0.6rem; color: var(--text-muted)">complete</span>
            </div>
        </div>
        <div class="flex-grow-1">
            <div class="mb-2" style="font-size: 0.82rem; color: var(--text-muted)">
                @if($pct === 100)
                    🎉 Your profile is complete! You'll appear in more searches.
                @elseif($pct >= 70)
                    Almost there! Fill in the remaining fields to maximise your visibility.
                @else
                    Complete your profile to unlock more job matches.
                @endif
            </div>
            <div class="progress" style="height: 8px; border-radius: 50px; background: #e2e8f0;">
                <div class="progress-bar" style="
                    width: {{ $pct }}%;
                    background: {{ $color }};
                    border-radius: 50px;
                    transition: width 0.8s ease;
                "></div>
            </div>
        </div>
    </div>

    {{-- Field checklist --}}
    <div>
        @foreach($allFields as $field => $meta)
        @php $filled = ! empty($user->{$field}); @endphp
        <div class="completion-item {{ $filled ? 'done' : 'todo' }}">
            <div class="ci-icon">
                <i class="bi {{ $filled ? 'bi-check-lg' : 'bi-x-lg' }}"></i>
            </div>
            <div class="flex-grow-1" style="font-weight: 500">
                <i class="bi {{ $meta['icon'] }} me-1" style="font-size: 0.75rem"></i>
                {{ $meta['label'] }}
            </div>
            @if(! $filled)
                <span style="font-size: 0.7rem; color: #9a3412; font-weight: 600">Missing</span>
            @endif
        </div>
        @endforeach
    </div>

    @if($pct < 100)
    <a href="{{ route('candidate.profile') }}" class="btn btn-primary btn-sm w-100 mt-3">
        <i class="bi bi-pencil me-2"></i>Complete Profile
    </a>
    @endif
</div>
