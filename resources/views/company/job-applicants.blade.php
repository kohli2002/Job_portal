@extends('layouts.dashboard')
@section('title', 'Applicants – ' . ($job->title ?? 'Job'))
@section('page-title', 'Job Applicants')

@section('sidebar-nav')
    @include('partials.company-sidebar')
@endsection

@push('styles')
<style>
    .updating { opacity: .5; pointer-events: none; }
</style>
@endpush

@section('content')

{{-- ── Page Header ─────────────────────────────────────────────────────── --}}
<div class="dash-page-header">
    <div>
        <div class="dash-page-title">Applicants</div>
        <div class="dash-breadcrumb">
            <a href="{{ route('company.dashboard') }}">Dashboard</a>
            <span class="mx-1">›</span>
            <a href="{{ route('company.applicants') }}">All Applicants</a>
            <span class="mx-1">›</span>
            {{ $job->title ?? 'Job' }}
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('company.applicants') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>All Applicants
        </a>
        <a href="{{ route('company.jobs.edit', $job->id) }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-pencil me-1"></i>Edit Job
        </a>
    </div>
</div>

{{-- ── Job Info Card ───────────────────────────────────────────────────── --}}
<div class="dash-card mb-4">
    <div class="d-flex align-items-center gap-4 flex-wrap">
        <div style="width:52px;height:52px;border-radius:12px;background:var(--primary-xlight);display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:1.4rem;flex-shrink:0">
            <i class="bi bi-briefcase"></i>
        </div>
        <div class="flex-grow-1">
            <h6 class="font-display fw-bold mb-1" style="font-size:1.05rem">{{ $job->title }}</h6>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="job-tag"><i class="bi bi-geo-alt me-1"></i>{{ $job->location }}</span>
                <span class="job-tag">{{ $job->type }}</span>
                <span class="job-tag">{{ $job->category }}</span>
                <span class="badge-status badge-{{ $job->status }}">{{ ucfirst($job->status) }}</span>
            </div>
        </div>
        <div class="d-flex gap-3 text-center">
            @php
                $total       = $applications->total();
                $pendingCnt  = $applications->getCollection()->where('status','pending')->count();
            @endphp
            <div>
                <div class="fw-bold text-primary" style="font-size:1.4rem">{{ $total }}</div>
                <div style="font-size:.75rem;color:var(--text-muted)">Total</div>
            </div>
            <div>
                <div class="fw-bold" style="font-size:1.4rem;color:#d97706">
                    {{ $applications->getCollection()->where('status','pending')->count() }}
                </div>
                <div style="font-size:.75rem;color:var(--text-muted)">Pending</div>
            </div>
            <div>
                <div class="fw-bold" style="font-size:1.4rem;color:#7c3aed">
                    {{ $applications->getCollection()->where('status','shortlisted')->count() }}
                </div>
                <div style="font-size:.75rem;color:var(--text-muted)">Shortlisted</div>
            </div>
        </div>
    </div>
</div>

{{-- ── Status Tab Filters ──────────────────────────────────────────────── --}}
@php
    $activeStatus = request('status', '');
    $allApps      = $job->applications();
    $tabDefs = [
        ''            => ['All',         $job->applications()->count()],
        'pending'     => ['Pending',     $job->applications()->where('status','pending')->count()],
        'shortlisted' => ['Shortlisted', $job->applications()->where('status','shortlisted')->count()],
        'interviewed' => ['Interviewed', $job->applications()->where('status','interviewed')->count()],
        'hired'       => ['Hired',       $job->applications()->where('status','hired')->count()],
        'rejected'    => ['Rejected',    $job->applications()->where('status','rejected')->count()],
    ];
@endphp

<div class="status-tabs">
    @foreach($tabDefs as $val => [$label, $count])
    <a href="{{ route('company.job-applicants', array_merge([$job->id], $val ? ['status' => $val] : [])) }}"
       class="status-tab {{ $activeStatus === $val ? 'active' : '' }}">
        {{ $label }}
        <span class="tab-count">{{ $count }}</span>
    </a>
    @endforeach
</div>

{{-- ── Bulk Action Bar ─────────────────────────────────────────────────── --}}
<div class="bulk-action-bar" id="bulkBar">
    <span class="me-2 fw-semibold" id="bulkCount">0 selected</span>
    <form action="{{ route('applications.bulk-status') }}" method="POST"
          class="d-flex align-items-center gap-2" id="bulkForm">
        @csrf
        <div id="bulkHiddenIds"></div>
        <select name="status" class="form-select form-select-sm" style="width:auto">
            <option value="">Change status to...</option>
            <option value="pending">Pending</option>
            <option value="shortlisted">Shortlisted</option>
            <option value="interviewed">Interviewed</option>
            <option value="hired">Hired</option>
            <option value="rejected">Rejected</option>
        </select>
        <button type="submit" class="btn btn-sm btn-light fw-bold">Apply</button>
    </form>
    <button class="btn btn-sm btn-outline-light ms-auto" onclick="clearSelection()">Cancel</button>
</div>

{{-- ── Applicants Table ────────────────────────────────────────────────── --}}
<div class="dash-card">

    @if($applications->isEmpty())
    {{-- Empty State --}}
    <div class="empty-state">
        <div class="empty-state-icon"><i class="bi bi-people"></i></div>
        <h5>No applicants yet</h5>
        <p style="color:var(--text-muted)">No one has applied for <strong>{{ $job->title }}</strong> yet.<br>Share the job to attract candidates.</p>
        <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-primary btn-sm" target="_blank">
            <i class="bi bi-eye me-1"></i>View Job Listing
        </a>
    </div>

    @else
    <div class="table-responsive">
        <table class="jn-table w-100" id="applicantsTable">
            <thead>
                <tr>
                    <th style="width:36px">
                        <input type="checkbox" class="form-check-input" id="selectAll" title="Select all">
                    </th>
                    <th>Candidate</th>
                    <th>Contact</th>
                    <th>Applied Date</th>
                    <th>Resume</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $app)
                @php
                    $candidate = $app->user ?? $app->candidate ?? null;
                    $statusColors = [
                        'pending'     => 'badge-pending',
                        'shortlisted' => 'badge-shortlisted',
                        'interviewed' => 'badge-interviewed',
                        'hired'       => 'badge-approved',
                        'rejected'    => 'badge-closed',
                    ];
                    $badgeClass = $statusColors[$app->status] ?? 'badge-pending';
                @endphp
                <tr class="{{ $app->status === 'hired' ? 'app-row-hired' : '' }}" data-id="{{ $app->id }}">

                    {{-- Checkbox --}}
                    <td>
                        <input type="checkbox" class="form-check-input row-check" value="{{ $app->id }}">
                    </td>

                    {{-- Candidate Name + Avatar --}}
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="applicant-avatar">
                                {{ strtoupper(substr($candidate->name ?? 'U', 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold" style="font-size:.9rem">
                                    {{ $candidate->name ?? 'Unknown' }}
                                </div>
                                @if($candidate?->category)
                                <div style="font-size:.75rem;color:var(--text-muted)">
                                    {{ $candidate->category }}
                                </div>
                                @endif
                            </div>
                        </div>
                    </td>

                    {{-- Email --}}
                    <td>
                        <div style="font-size:.83rem;color:var(--text-mid)">
                            <i class="bi bi-envelope me-1" style="color:var(--text-muted)"></i>
                            {{ $candidate->email ?? '—' }}
                        </div>
                        @if($candidate?->phone)
                        <div style="font-size:.78rem;color:var(--text-muted);margin-top:2px">
                            <i class="bi bi-telephone me-1"></i>{{ $candidate->phone }}
                        </div>
                        @endif
                    </td>

                    {{-- Applied Date --}}
                    <td>
                        <div style="font-size:.83rem;color:var(--text-muted)">
                            {{ $app->created_at->format('d M Y') }}
                        </div>
                        <div style="font-size:.73rem;color:var(--text-light)">
                            {{ $app->created_at->diffForHumans() }}
                        </div>
                    </td>

                    {{-- Resume --}}
                    <td>
                        @if(! empty($app->resume))
                        <a href="{{ route('applications.resume', $app->id) }}"
                           class="btn-resume" target="_blank">
                            <i class="bi bi-download"></i>Resume
                        </a>
                        @elseif($candidate?->resume)
                        <a href="{{ asset('storage/' . $candidate->resume) }}"
                           class="btn-resume" target="_blank">
                            <i class="bi bi-download"></i>Profile CV
                        </a>
                        @else
                        <span style="font-size:.78rem;color:var(--text-light)">
                            <i class="bi bi-dash"></i> None
                        </span>
                        @endif
                    </td>

                    {{-- Status — inline AJAX update --}}
                    <td>
                        <select class="status-select status-{{ $app->status }}"
                                data-id="{{ $app->id }}"
                                data-url="{{ route('applications.status', $app->id) }}"
                                onchange="updateStatus(this)">
                            <option value="pending"     {{ $app->status === 'pending'     ? 'selected' : '' }}>Pending</option>
                            <option value="shortlisted" {{ $app->status === 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                            <option value="interviewed" {{ $app->status === 'interviewed' ? 'selected' : '' }}>Interviewed</option>
                            <option value="hired"       {{ $app->status === 'hired'       ? 'selected' : '' }}>Hired</option>
                            <option value="rejected"    {{ $app->status === 'rejected'    ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </td>

                    {{-- Actions --}}
                    <td>
                        <div class="d-flex gap-1">
                            {{-- Cover Letter --}}
                            @if($app->cover_letter)
                            <button type="button"
                                    class="btn btn-outline-secondary btn-sm px-2 py-1"
                                    style="font-size:.72rem"
                                    title="View Cover Letter"
                                    data-bs-toggle="modal"
                                    data-bs-target="#coverModal{{ $app->id }}">
                                <i class="bi bi-file-text"></i>
                            </button>
                            @endif

                            {{-- Note --}}
                            <button type="button"
                                    class="btn btn-outline-primary btn-sm px-2 py-1"
                                    style="font-size:.72rem"
                                    title="Add Note"
                                    data-bs-toggle="modal"
                                    data-bs-target="#noteModal{{ $app->id }}">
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
                            <div class="modal-header border-0">
                                <h6 class="modal-title font-display fw-bold">
                                    <i class="bi bi-file-text me-2 text-primary"></i>
                                    Cover Letter – {{ $candidate->name ?? 'Candidate' }}
                                </h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body pt-0">
                                <p style="white-space:pre-line;font-size:.9rem;line-height:1.75;color:var(--text-mid)">{{ $app->cover_letter }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Internal Note Modal --}}
                <div class="modal fade" id="noteModal{{ $app->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content" style="border-radius:var(--radius-lg);border:none">
                            <div class="modal-header border-0">
                                <h6 class="modal-title font-display fw-bold">
                                    <i class="bi bi-sticky me-2 text-primary"></i>
                                    Internal Note – {{ $candidate->name ?? 'Candidate' }}
                                </h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body pt-0">
                                <form action="{{ route('applications.note', $app->id) }}" method="POST">
                                    @csrf
                                    <textarea name="company_notes" class="form-control" rows="4"
                                              placeholder="Private note (only visible to your team)...">{{ $app->company_notes ?? '' }}</textarea>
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
        <p class="text-muted mb-0" style="font-size:.85rem">
            Showing {{ $applications->firstItem() }}–{{ $applications->lastItem() }}
            of {{ $applications->total() }} applicant(s)
        </p>
        {{ $applications->withQueryString()->links() }}
    </div>
    @endif

    @endif
</div>

@endsection

@push('scripts')
<script>
// ── Inline AJAX status update ─────────────────────────────────────────────
function updateStatus(select) {
    const url    = select.dataset.url;
    const status = select.value;
    const td     = select.closest('td');

    td.style.opacity = '.4';
    td.style.pointerEvents = 'none';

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
            select.className = `status-select status-${data.status}`;
            showToast('Status updated to ' + data.status_label, 'success');
            // Highlight hired rows green
            const row = select.closest('tr');
            row.classList.toggle('app-row-hired', data.status === 'hired');
        } else {
            showToast('Update failed.', 'error');
        }
    })
    .catch(() => showToast('Network error.', 'error'))
    .finally(() => { td.style.opacity = '1'; td.style.pointerEvents = 'auto'; });
}

// ── Bulk selection ────────────────────────────────────────────────────────
const selectAll = document.getElementById('selectAll');
const bulkBar   = document.getElementById('bulkBar');
const bulkCount = document.getElementById('bulkCount');
const bulkIds   = document.getElementById('bulkHiddenIds');

function getChecked() {
    return [...document.querySelectorAll('.row-check:checked')].map(c => c.value);
}

function updateBulkBar() {
    const ids = getChecked();
    if (ids.length > 0) {
        bulkCount.textContent = ids.length + ' selected';
        bulkBar.classList.add('show');
        bulkIds.innerHTML = ids.map(id =>
            `<input type="hidden" name="application_ids[]" value="${id}">`
        ).join('');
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
document.querySelectorAll('.row-check').forEach(c => c.addEventListener('change', updateBulkBar));

// ── Toast ─────────────────────────────────────────────────────────────────
function showToast(msg, type = 'success') {
    const t = document.createElement('div');
    t.style.cssText = `
        position:fixed;bottom:24px;right:24px;z-index:9999;
        background:${type === 'success' ? '#0f172a' : '#dc2626'};
        color:#fff;padding:12px 20px;border-radius:10px;
        font-family:var(--font-body);font-size:.88rem;font-weight:600;
        box-shadow:0 8px 24px rgba(0,0,0,.2);animation:slideIn .3s ease;
    `;
    t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 3000);
}
</script>
<style>
@keyframes slideIn { from { transform:translateY(20px);opacity:0 } to { transform:translateY(0);opacity:1 } }
</style>
@endpush