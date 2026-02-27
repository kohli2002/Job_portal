<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Company;
use App\Models\Job;
use App\Models\User;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function dashboard()
    {
        $jobs        = Job::with('company')->latest()->take(10)->get();
        $companies   = Company::with('user')->latest()->take(10)->get();
        $candidates  = User::where('role', 'candidate')->latest()->take(10)->get();

        return view('admin.dashboard', compact('jobs', 'companies', 'candidates'));
    }

    public function jobs()
    {
        $jobs = Job::with('company')->withCount('applications')->latest()->paginate(20);
        return view('admin.jobs', compact('jobs'));
    }

    public function companies()
    {
        $companies = Company::with('user')->withCount('jobs')->latest()->paginate(20);
        return view('admin.companies', compact('companies'));
    }

    public function candidates()
    {
        $candidates = User::where('role', 'candidate')
            ->withCount('applications')
            ->latest()
            ->paginate(20);
        return view('admin.candidates', compact('candidates'));
    }

    public function deleteJob(Job $job)
    {
        $job->delete();
        return back()->with('success', 'Job deleted.');
    }

    public function deleteUser(User $user)
    {
        $user->delete();
        return back()->with('success', 'User deleted.');
    }
}
