<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CandidateController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:candidate']);
    }

    public function dashboard()
    {
        $user = Auth::user()->load('applications.job.company');
        $applications = $user->applications()->with('job.company')->latest()->get();
        $profileViews = 48; // Replace with real analytics

        return view('candidate.dashboard', compact('applications', 'profileViews'));
    }
}
