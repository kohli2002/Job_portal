<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use App\Models\SavedJob;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CandidateDashboardController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['auth', 'role:candidate']);
    // }

    // ─── Dashboard Overview ───────────────────────────────────────────────────
    public function dashboard(): View
    {
        $user         = Auth::user();
        $applications = $user->applications()
                             ->with('job.company')
                             ->latest()
                             ->take(5)
                             ->get();
        $savedJobs    = $user->savedJobs()
                             ->with('company')
                             ->latest('saved_jobs.created_at')
                             ->take(5)
                             ->get();

        $stats = [
            'total_applications' => $user->applications()->count(),
            'pending'            => $user->applications()->where('status', 'pending')->count(),
            'shortlisted'        => $user->applications()->where('status', 'shortlisted')->count(),
            'hired'              => $user->applications()->where('status', 'hired')->count(),
            'saved_jobs'         => $user->savedJobs()->count(),
            'profile_pct'        => $user->profileCompletion(),
        ];

        return view('candidate.dashboard', compact('applications', 'savedJobs', 'stats'));
    }

    // ─── My Applications ──────────────────────────────────────────────────────
    public function applications(Request $request): View
    {
        $query = Auth::user()
                     ->applications()
                     ->with('job.company')
                     ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $term = $request->search;
            $query->whereHas('job', fn($q) => $q->where('title', 'like', "%{$term}%"));
        }

        $applications = $query->paginate(10)->withQueryString();

        return view('candidate.applications', compact('applications'));
    }

    // ─── Saved Jobs ───────────────────────────────────────────────────────────
    public function savedJobs(Request $request): View
    {
        $query = Auth::user()
                     ->savedJobs()
                     ->with('company')
                     ->latest('saved_jobs.created_at');

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(fn($q) => $q->where('title', 'like', "%{$term}%")
                                      ->orWhere('location', 'like', "%{$term}%"));
        }

        $savedJobs = $query->paginate(10)->withQueryString();

        return view('candidate.saved-jobs', compact('savedJobs'));
    }

    // ─── Profile ──────────────────────────────────────────────────────────────
    public function profile(): View
    {
        $user = Auth::user();
        return view('candidate.profile', compact('user'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'phone'     => 'nullable|string|max:20',
            'category'  => 'nullable|string|max:100',
            'skills'    => 'nullable|string|max:500',
            'bio'       => 'nullable|string|max:1000',
            'location'  => 'nullable|string|max:255',
            'linkedin'  => 'nullable|url|max:255',
            'portfolio' => 'nullable|url|max:255',
            'avatar'    => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'resume'    => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        // Handle resume upload
        if ($request->hasFile('resume')) {
            if ($user->resume) Storage::disk('public')->delete($user->resume);
            $validated['resume'] = $request->file('resume')->store('resumes', 'public');
        }

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully!');
    }

    public function changePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password'  => 'required',
            'password'          => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password changed successfully!');
    }

    // ── Job Alerts ────────────────────────────────────────────────────────────
    public function jobAlerts(): View
    {
        $user = Auth::user();

        // Load saved alert preferences from user meta (stored in JSON in bio fallback)
        // We use a separate approach: store in session/user preferences column
        // For now we read from a simple JSON field we add to user or use defaults
        $alerts = json_decode($user->job_alerts ?? '{}', true) ?? [];

        // Suggested jobs matching their profile category
        $suggestedJobs = Job::where('status', 'open')
            ->when($user->category, fn($q) => $q->where('category', $user->category))
            ->latest()
            ->take(5)
            ->get();

        return view('candidate.job-alerts', compact('alerts', 'suggestedJobs'));
    }

    public function saveJobAlerts(Request $request): RedirectResponse
    {
        $request->validate([
            'alert_keywords'  => 'nullable|string|max:255',
            'alert_location'  => 'nullable|string|max:255',
            'alert_category'  => 'nullable|string|max:100',
            'alert_type'      => 'nullable|string|max:50',
            'alert_frequency' => 'required|in:daily,weekly,never',
            'email_alerts'    => 'nullable|boolean',
        ]);

        $user = Auth::user();

        $alerts = [
            'keywords'  => $request->input('alert_keywords'),
            'location'  => $request->input('alert_location'),
            'category'  => $request->input('alert_category'),
            'type'      => $request->input('alert_type'),
            'frequency' => $request->input('alert_frequency', 'weekly'),
            'email'     => $request->boolean('email_alerts'),
        ];

        // Store in the user's job_alerts column (add via migration if missing,
        // or store in bio as a workaround — we use a dedicated column approach)
        $user->update(['job_alerts' => json_encode($alerts)]);

        return back()->with('success', 'Job alert preferences saved!');
    }

    // ── Settings ──────────────────────────────────────────────────────────────
    public function settings(): View
    {
        $user = Auth::user();
        $prefs = json_decode($user->preferences ?? '{}', true) ?? [];
        return view('candidate.settings', compact('user', 'prefs'));
    }

    public function saveSettings(Request $request): RedirectResponse
    {
        $request->validate([
            'notify_application_update' => 'nullable|boolean',
            'notify_new_messages'       => 'nullable|boolean',
            'notify_job_recommendations'=> 'nullable|boolean',
            'profile_visibility'        => 'required|in:public,private,companies_only',
            'show_resume'               => 'nullable|boolean',
        ]);

        $user = Auth::user();

        $prefs = [
            'notify_application_update'  => $request->boolean('notify_application_update'),
            'notify_new_messages'        => $request->boolean('notify_new_messages'),
            'notify_job_recommendations' => $request->boolean('notify_job_recommendations'),
            'profile_visibility'         => $request->input('profile_visibility', 'public'),
            'show_resume'                => $request->boolean('show_resume'),
        ];

        $user->update(['preferences' => json_encode($prefs)]);

        return back()->with('success', 'Settings saved successfully!');
    }

}

