@extends('layouts.dashboard')
@section('title', 'Applicants – ' . ($company->company_name ?? 'Company'))
@section('page-title', 'Applicants')

@section('sidebar-nav')
    @include('partials.company-sidebar')
@endsection

@push('styles')
<style>
    .status-select-wrap { position: relative; display: inline-block; }
    .updating { opacity: .5; pointer-events: none; }
</style>
@endpush

@section('content')

<div class="dash-page-header">
    <div>
        <div class="dash-page-title">All Applicants</div>
        <div class="dash-breadcrumb">
            <a href="{{ route('company.dashboard') }}">Dashboard</a>
            <span class="mx-1">›</span> Applicants
        </div>
    </div>
    <a href="{{ route('company.jobs.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Post New Job
    </a>
</div>

{{-- ── Status Tab Filters ─────────────────────────────────────────── --}}
<div class="status-tabs">
    @php
        $activeStatus = request('status', '');
        $tabDefs = [
            ''            => ['All',         $statusCounts['all']],
            'pending'     => ['Pending',     $statusCounts['pending']],
            'shortlisted' => ['Shortlisted', $statusCounts['shortlisted']],
            'interviewed' => ['Interviewed', $statusCounts['interviewed']],
            'hired'       => ['Hired',       $statusCounts['hired']],
            'rejected'    => ['Rejected',    $statusCounts['rejected']],
        ];
    @endphp
    @foreach($tabDefs as $val => [$label, $count])
    <a href="{{ route('company.applicants', array_merge(request()->except('status','page'), $val ? ['status' => $val] : [])) }}"
       class="status-tab {{ $activeStatus === $val ? 'active' : '' }}">
        {{ $label }}
        <span class="tab-count">{{ $count }}</span>
    </a>
    @endforeach
</div>

{{-- ── Filter Bar ──────────────────────────────────────────────────── --}}
<div class="filter-bar d-flex flex-wrap gap-3 align-items-end">
    <form method="GET" action="{{ route('company.applicants') }}" class="d-flex flex-wrap gap-2 align-items-end w-100">
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <div class="flex-grow-1" style="min-width:180px">
            <label class="form-label mb-1" style="font-size:0.8rem;font-weight:600">Search Candidate</label>
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Candidate name..." value="{{ request('search') }}">
        </div>
        <div style="min-width:160px">
            <label class="form-label mb-1" style="font-size:0.8rem;font-weight:600">Filter by Job</label>
            <select name="job_id" class="form-select form-select-sm">
                <option value="">All Jobs</option>
                @foreach($jobOptions as $id => $title)
                <option value="{{ $id }}" {{ request('job_id') == $id ? 'selected' : '' }}>{{ $title }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm align-self-end">
            <i class="bi bi-search me-1"></i>Filter
        </button>
        <a href="{{ route('company.applicants') }}" class="btn btn-outline-secondary btn-sm align-self-end">
            Clear
        </a>
    </form>
</div>

{{-- ── Bulk Action Bar ─────────────────────────────────────────────── --}}
<div class="bulk-action-bar" id="bulkBar">
    <span class="me-2 fw-semibold" id="bulkCount">0 selected</span>
    <form action="{{ route('applications.bulk-status') }}" method="POST" class="d-flex align-items-center gap-2" id="bulkForm">
        @csrf
        <div id="bulkHiddenIds"></div>
        <select name="status" class="form-select form-select-sm" style="width:auto">
            <option value="">Change status to...</option>
            @foreach(\App\Models\Application::$statuses as $val => $label)
            <option value="{{ $val }}">{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-sm btn-light fw-bold">Apply</button>
    </form>
    <button class="btn btn-sm btn-outline-light ms-auto" onclick="clearSelection()">Cancel</button>
</div>

{{-- ── Applicants Table ────────────────────────────────────────────── --}}
<div class="dash-card">
    @if($applications->isEmpty())
    <div class="empty-state">
        <div class="empty-state-icon"><i class="bi bi-people"></i></div>
        <h5>No applicants found</h5>
        <p>Applicants will appear here once candidates apply for your jobs.</p>
        <a href="{{ route('company.jobs.create') }}" class="btn btn-primary btn-sm">Post a Job</a>
    </div>
    @else
    <div class="table-responsive">
        <table class="jn-table w-100" id="applicantsTable">
            <thead>
                <tr>
                    <th style="width:36px">
                        <input type="checkbox" class="form-check-input" id="selectAll">
                    </th>
                    <th>Candidate</th>
                    <th>Applied For</th>
                    <th>Applied Date</th>
                    <th>Resume</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $app)
                <tr class="{{ $app->status === 'hired' ? 'app-row-hired' : '' }}" data-id="{{ $app->id }}">
                    {{-- Checkbox --}}
                    <td>
                        <input type="checkbox" class="form-check-input row-check" value="{{ $app->id }}">
                    </td>

                    {{-- Candidate --}}
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="applicant-avatar">
                                {{ strtoupper(substr($app->candidate->name ?? 'U', 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold" style="font-size:0.9rem">
                                    {{ $app->candidate->name ?? '—' }}
                                </div>
                                <div style="font-size:0.78rem;color:var(--text-muted)">
                                    {{ $app->candidate->email ?? '' }}
                                </div>
                            </div>
                        </div>
                    </td>

                    {{-- Job --}}
                    <td>
                        <div style="font-size:0.88rem;font-weight:600">{{ $app->job->title ?? '—' }}</div>
                        <span class="job-tag" style="font-size:0.72rem">{{ $app->job->type ?? '' }}</span>
                    </td>

                    {{-- Date --}}
                    <td>
                        <span style="font-size:0.82rem;color:var(--text-muted)">
                            {{ $app->created_at->format('M d, Y') }}
                        </span>
                        <br>
                        <span style="font-size:0.73rem;color:var(--text-light)">
                            {{ $app->created_at->diffForHumans() }}
                        </span>
                    </td>

                    {{-- Resume --}}
                    <td>
                        @if($app->hasResume())
                        <a href="{{ route('applications.resume', $app->id) }}"
                           class="btn-resume" target="_blank">
                            <i class="bi bi-download"></i>Resume
                        </a>
                        @else
                        <span style="font-size:0.78rem;color:var(--text-light)">Not uploaded</span>
                        @endif
                    </td>

                    {{-- Status (inline AJAX select) --}}
                    <td>
                        <select class="status-select status-{{ $app->status }}"
                                data-id="{{ $app->id }}"
                                data-url="{{ route('applications.status', $app->id) }}"
                                onchange="updateStatus(this)">
                            @foreach(\App\Models\Application::$statuses as $val => $label)
                            <option value="{{ $val }}" {{ $app->status === $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                    </td>

                    {{-- Actions --}}
                    <td>
                        <div class="d-flex gap-1 align-items-center">
                            {{-- View cover letter --}}
                            @if($app->cover_letter)
                            <button type="button"
                                    class="btn btn-outline-secondary btn-sm px-2 py-1"
                                    style="font-size:0.72rem"
                                    data-bs-toggle="modal"
                                    data-bs-target="#coverModal{{ $app->id }}"
                                    title="View Cover Letter">
                                <i class="bi bi-file-text"></i>
                            </button>
                            @endif

                            {{-- Note --}}
                            <button type="button"
                                    class="btn btn-outline-primary btn-sm px-2 py-1"
                                    style="font-size:0.72rem"
                                    data-bs-toggle="modal"
                                    data-bs-target="#noteModal{{ $app->id }}"
                                    title="Add Note">
                                <i class="bi bi-sticky"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                {{-- Cover Letter Modal --}}
                @if($app->cover_letter)
                <div class="modal fade" id="coverModal{{ $app->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content" style="border-radius:var(--radius-lg);border:none">
                            <div class="modal-header border-0 pb-0">
                                <h6 class="modal-title font-display fw-bold">
                                    Cover Letter – {{ $app->candidate->name ?? 'Candidate' }}
                                </h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p style="white-space:pre-line;font-size:0.9rem;line-height:1.7;color:var(--text-mid)">
                                    {{ $app->cover_letter }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Note Modal --}}
                <div class="modal fade" id="noteModal{{ $app->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content" style="border-radius:var(--radius-lg);border:none">
                            <div class="modal-header border-0 pb-0">
                                <h6 class="modal-title font-display fw-bold">
                                    Internal Note – {{ $app->candidate->name ?? 'Candidate' }}
                                </h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('applications.note', $app->id) }}" method="POST">
                                    @csrf
                                    <textarea name="company_notes" class="form-control" rows="4"
                                              placeholder="Private notes about this candidate (only visible to your team)...">{{ $app->company_notes }}</textarea>
                                    <button type="submit" class="btn btn-primary btn-sm mt-3 w-100">
                                        <i class="bi bi-save me-1"></i>Save Note
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($applications->hasPages())
    <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <p class="text-muted mb-0" style="font-size:0.85rem">
            Showing {{ $applications->firstItem() }}–{{ $applications->lastItem() }}
            of {{ $applications->total() }} applicants
        </p>
        {{ $applications->withQueryString()->links() }}
    </div>
    @endif
    @endif
</div>

@endsection

@push('scripts')
<script>
// ── Inline status update via AJAX ─────────────────────────────────────────
function updateStatus(select) {
    const id     = select.dataset.id;
    const url    = select.dataset.url;
    const status = select.value;
    const wrap   = select.closest('td');

    wrap.classList.add('updating');

    fetch(url, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: JSON.stringify({ status }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            // Update select class for colour
            select.className = `status-select status-${data.status}`;
            showToast(`Status updated to ${data.status_label}`, 'success');
        } else {
            showToast('Update failed', 'error');
        }
    })
    .catch(() => showToast('Network error', 'error'))
    .finally(() => wrap.classList.remove('updating'));
}

// ── Bulk selection ────────────────────────────────────────────────────────
const selectAll  = document.getElementById('selectAll');
const bulkBar    = document.getElementById('bulkBar');
const bulkCount  = document.getElementById('bulkCount');
const bulkIds    = document.getElementById('bulkHiddenIds');

function getChecked() {
    return [...document.querySelectorAll('.row-check:checked')].map(c => c.value);
}

function updateBulkBar() {
    const ids = getChecked();
    if (ids.length > 0) {
        bulkCount.textContent = ids.length + ' selected';
        bulkBar.classList.add('show');
        bulkIds.innerHTML = ids.map(id => `<input type="hidden" name="application_ids[]" value="${id}">`).join('');
    } else {
        bulkBar.classList.remove('show');
    }
}

function clearSelection() {
    document.querySelectorAll('.row-check, #selectAll').forEach(c => c.checked = false);
    bulkBar.classList.remove('show');
}

selectAll?.addEventListener('change', () => {
    document.querySelectorAll('.row-check').forEach(c => c.checked = selectAll.checked);
    updateBulkBar();
});

document.querySelectorAll('.row-check').forEach(c => {
    c.addEventListener('change', updateBulkBar);
});

// ── Toast notification ────────────────────────────────────────────────────
function showToast(msg, type = 'success') {
    const toast = document.createElement('div');
    toast.style.cssText = `
        position: fixed; bottom: 24px; right: 24px; z-index: 9999;
        background: ${type === 'success' ? '#0f172a' : '#dc2626'};
        color: #fff; padding: 12px 20px; border-radius: 10px;
        font-family: var(--font-body); font-size: 0.88rem; font-weight: 600;
        box-shadow: 0 8px 24px rgba(0,0,0,0.2);
        animation: slideIn 0.3s ease;
    `;
    toast.textContent = msg;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}
</script>

<style>
@keyframes slideIn { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
</style>
@endpush
