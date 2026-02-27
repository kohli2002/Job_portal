<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicationController extends Controller
{
    // ─── Candidate: Submit Application ───────────────────────────────────────
    public function store(Request $request, Job $job): RedirectResponse
    {
        abort_unless(Auth::check() && Auth::user()->isCandidate(), 403);

        // Prevent duplicate applications
        if (Application::where('job_id', $job->id)->where('user_id', Auth::id())->exists()) {
            return back()->with('error', 'You have already applied for this position.');
        }

        // Prevent applying to closed jobs
        if ($job->status !== 'open') {
            return back()->with('error', 'This job is no longer accepting applications.');
        }

        $validated = $request->validate([
            'cover_letter' => 'nullable|string|max:3000',
            'resume'       => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $resumePath = null;
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
        } elseif (Auth::user()->resume) {
            // Fall back to profile resume if no file uploaded
            $resumePath = Auth::user()->resume;
        }

        Application::create([
            'job_id'       => $job->id,
            'user_id'      => Auth::id(),
            'cover_letter' => $validated['cover_letter'] ?? null,
            'resume'       => $resumePath,
            'status'       => Application::STATUS_PENDING,
        ]);

        return back()->with('success', 'Application submitted successfully! Good luck! 🎉');
    }

    // ─── Candidate: Withdraw Application ─────────────────────────────────────
    public function withdraw(Application $application): RedirectResponse
    {
        abort_unless(Auth::id() === $application->user_id, 403);

        // Only allow withdrawal when pending
        if ($application->status !== Application::STATUS_PENDING) {
            return back()->with('error', 'You can only withdraw a pending application.');
        }

        $application->delete();

        return back()->with('success', 'Application withdrawn.');
    }

    // ─── Company: Update Application Status ──────────────────────────────────
    public function updateStatus(Request $request, Application $application): RedirectResponse|JsonResponse
    {
        // Ensure the auth'd company owns this application's job
        $company = Auth::user()->company;
        abort_unless($company && $application->job->company_id === $company->id, 403);

        $request->validate([
            'status' => 'required|in:pending,shortlisted,interviewed,hired,rejected',
            'company_notes' => 'nullable|string|max:1000',
        ]);

        $application->update([
            'status'        => $request->status,
            'company_notes' => $request->company_notes ?? $application->company_notes,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success'      => true,
                'status'       => $application->status,
                'status_label' => $application->status_label,
                'badge_class'  => $application->badge_class,
            ]);
        }

        return back()->with('success', 'Applicant status updated to ' . $application->status_label . '.');
    }

    // ─── Company: Bulk Status Update ─────────────────────────────────────────
    public function bulkUpdateStatus(Request $request): RedirectResponse
    {
        $company = Auth::user()->company;
        abort_unless($company, 403);

        $request->validate([
            'application_ids'   => 'required|array|min:1',
            'application_ids.*' => 'integer|exists:applications,id',
            'status'            => 'required|in:pending,shortlisted,interviewed,hired,rejected',
        ]);

        Application::whereIn('id', $request->application_ids)
            ->whereHas('job', fn($q) => $q->where('company_id', $company->id))
            ->update(['status' => $request->status]);

        $count = count($request->application_ids);
        return back()->with('success', "{$count} applicant(s) updated to {$request->status}.");
    }

    // ─── Company / Admin: Download Resume ────────────────────────────────────
    public function downloadResume(Application $application): StreamedResponse|RedirectResponse
    {
        // Allow: the candidate themselves, the company that owns the job, or admin
        $user = Auth::user();
        $authorized = $user->isAdmin()
            || ($user->isCandidate() && $user->id === $application->user_id)
            || ($user->isCompany() && $user->company
                && $application->job->company_id === $user->company->id);

        abort_unless($authorized, 403);

        if (! $application->resume || ! Storage::disk('public')->exists($application->resume)) {
            return back()->with('error', 'Resume file not found.');
        }

        $fileName = 'resume_' . $application->candidate->name . '_' . $application->id . '.pdf';

        return Storage::disk('public')->download($application->resume, $fileName);
    }

    // ─── Company: Add Internal Note ───────────────────────────────────────────
    public function addNote(Request $request, Application $application): RedirectResponse
    {
        $company = Auth::user()->company;
        abort_unless($company && $application->job->company_id === $company->id, 403);

        $request->validate(['company_notes' => 'required|string|max:1000']);

        $application->update(['company_notes' => $request->company_notes]);

        return back()->with('success', 'Note saved.');
    }
}
