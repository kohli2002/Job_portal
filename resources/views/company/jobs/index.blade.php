@extends('layouts.dashboard')

@section('title','My Jobs – JobNest')
@section('page-title','My Job Listings')

@section('sidebar-nav')
<div class="nav-section-label">Main</div>
<a href="{{ route('company.dashboard') }}" class="sidebar-link">
    <i class="bi bi-grid-1x2"></i>Overview
</a>

<a href="{{ route('company.jobs.index') }}" class="sidebar-link active">
    <i class="bi bi-briefcase"></i>Job Listings
</a>

<a href="{{ route('company.jobs.create') }}" class="sidebar-link">
    <i class="bi bi-plus-circle"></i>Post Job
</a>
@endsection

@section('content')

<div class="dash-card">

    <div class="dash-card-title">
        My Jobs
        <a href="{{ route('company.jobs.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus"></i> Post Job
        </a>
    </div>

    <div class="table-responsive">
        <table class="jn-table w-100">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Applicants</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($jobs as $job)
                <tr>
                    <td>{{ $job->title }}</td>
                    <td>{{ $job->type }}</td>
                    <td>{{ $job->applications_count }}</td>
                    <td>
                        <span class="badge-status badge-{{ $job->status }}">
                            {{ ucfirst($job->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('company.jobs.edit',$job->id) }}"
                           class="btn btn-outline-primary btn-sm">
                           <i class="bi bi-pencil"></i>
                        </a>

                        <form method="POST"
                              action="{{ route('company.jobs.destroy',$job->id) }}"
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm"
                              onclick="return confirm('Delete job?')">
                              <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        No jobs posted yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $jobs->links() }}
    </div>

</div>

@endsection