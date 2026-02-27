<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CompanyDashboardController extends Controller

    {

    /**
     * Returns the authenticated user's Company model or aborts.
     */
    private function company()
    {
        $company = Auth::user()->company;
        abort_if(! $company, 403, 'Company profile not found. Please complete your registration.');
        return $company;
    }

    // ─── Dashboard Overview ───────────────────────────────────────────────────
    public function dashboard(): View
    {
        $company = $this->company();

        $jobs = $company->jobs()
                        ->withCount('applications')
                        ->latest()
                        ->take(5)
                        ->get();

        $recentApplications = Application::forCompany($company->id)
                                         ->with(['candidate', 'job'])
                                         ->latest()
                                         ->take(5)
                                         ->get();

        $stats = [
            'active_jobs'         => $company->jobs()->where('status', 'open')->count(),
            'total_jobs'          => $company->jobs()->count(),
            'total_applications'  => Application::forCompany($company->id)->count(),
            'pending'             => Application::forCompany($company->id)->where('status', 'pending')->count(),
            'shortlisted'         => Application::forCompany($company->id)->where('status', 'shortlisted')->count(),
            'hired'               => Application::forCompany($company->id)->where('status', 'hired')->count(),
        ];

        return view('company.dashboard', compact('jobs', 'recentApplications', 'stats', 'company'));
    }

    // ─── Job Listings ─────────────────────────────────────────────────────────
    public function jobs(Request $request): View
    {
        $company = $this->company();

        $query = $company->jobs()->withCount('applications')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $jobs = $query->paginate(10)->withQueryString();

        return view('company.jobs', compact('jobs', 'company'));
    }

    // ─── Applicants ───────────────────────────────────────────────────────────
    /**
     * All applicants across all jobs for this company.
     */
    public function applicants(Request $request): View
    {
        $company = $this->company();

        $query = Application::forCompany($company->id)
                            ->with(['candidate', 'job'])
                            ->latest();

        // Filter by job
        if ($request->filled('job_id')) {
            $query->where('job_id', $request->job_id);
        }
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        // Search by candidate name
        if ($request->filled('search')) {
            $term = $request->search;
            $query->whereHas('candidate', fn($q) => $q->where('name', 'like', "%{$term}%"));
        }

        $applications = $query->paginate(15)->withQueryString();

        // Job list for filter dropdown
        $jobOptions = $company->jobs()->orderBy('title')->pluck('title', 'id');

        $statusCounts = [
            'all'         => Application::forCompany($company->id)->count(),
            'pending'     => Application::forCompany($company->id)->where('status', 'pending')->count(),
            'shortlisted' => Application::forCompany($company->id)->where('status', 'shortlisted')->count(),
            'interviewed' => Application::forCompany($company->id)->where('status', 'interviewed')->count(),
            'hired'       => Application::forCompany($company->id)->where('status', 'hired')->count(),
            'rejected'    => Application::forCompany($company->id)->where('status', 'rejected')->count(),
        ];

        return view('company.applicants', compact('applications', 'jobOptions', 'statusCounts', 'company'));
    }

    /**
     * Applicants for a specific job.
     */
    public function jobApplicants(Request $request, Job $job): View
    {
        $company = $this->company();

        // Ensure this job belongs to the authenticated company
        abort_if($job->company_id !== $company->id, 403);

        $query = $job->applications()->with('candidate')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $applications = $query->paginate(15)->withQueryString();

        return view('company.job-applicants', compact('applications', 'job', 'company'));
    }

    // ─── Company Profile ──────────────────────────────────────────────────────
    public function profile(): View
    {
        $company = $this->company();
        return view('company.profile', compact('company'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $company = $this->company();

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'industry'     => 'nullable|string|max:100',
            'size'         => 'nullable|string|max:50',
            'founded_year' => 'nullable|integer|min:1800|max:' . date('Y'),
            'website'      => 'nullable|url|max:255',
            'description'  => 'nullable|string|max:2000',
            'location'     => 'nullable|string|max:255',
            'logo'         => 'nullable|image|mimes:jpeg,png,webp,svg|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($company->logo) Storage::disk('public')->delete($company->logo);
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $company->update($validated);

        return back()->with('success', 'Company profile updated!');
    }

    // ─── Analytics ────────────────────────────────────────────────────────────
    public function analytics(): View
    {
        $company = $this->company();

        // Applications over last 30 days grouped by date
        $dailyApps = Application::forCompany($company->id)
            ->where('created_at', '>=', now()->subDays(30))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date');

        // Applications by status
        $byStatus = Application::forCompany($company->id)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        // Top jobs by application count
        $topJobs = $company->jobs()
            ->withCount('applications')
            ->orderByDesc('applications_count')
            ->take(5)
            ->get();

        return view('company.analytics', compact('dailyApps', 'byStatus', 'topJobs', 'company'));
    }
}