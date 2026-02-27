<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class JobController extends Controller
{
    /**
     * Public: Browse jobs with search & filters
     */
    public function index(Request $request)
    {
        $query = Job::with('company')->open();

        if ($request->filled('q')) {
            $query->search($request->q);
        }
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $jobs = $query->latest()->paginate(12);

        return view('jobs.index', compact('jobs'));
    }

    /**
     * Public: Show a single job
     */
    public function show(Job $job)
    {
        $job->load('company');
        return view('jobs.show', compact('job'));
    }

    /**
     * Candidate: Apply for a job
     */
    public function apply(Request $request, Job $job)
    {
        abort_unless(Auth::check() && Auth::user()->isCandidate(), 403);

        // Check if already applied
        $alreadyApplied = Application::where('job_id', $job->id)
            ->where('user_id', Auth::id())
            ->exists();

        if ($alreadyApplied) {
            return back()->with('error', 'You have already applied for this job.');
        }

        $request->validate([
            'cover_letter' => 'nullable|string|max:2000',
            'resume'       => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $resumePath = null;
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
        }

        Application::create([
            'job_id'       => $job->id,
            'user_id'      => Auth::id(),
            'cover_letter' => $request->cover_letter,
            'resume'       => $resumePath,
            'status'       => 'pending',
        ]);

        return back()->with('success', 'Application submitted successfully! Good luck!');
    }
}
