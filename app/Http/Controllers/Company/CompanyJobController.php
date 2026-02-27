<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyJobController extends Controller
{
    private function company()
    {
        return Auth::user()->company;
    }

    // List jobs
    public function index()
    {
        $jobs = $this->company()->jobs()->latest()->paginate(10);
        return view('company.jobs.index', compact('jobs'));
    }

    // Show create form
    public function create()
    {
        return view('company.job-form');
    }

    // Store job
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'category'    => 'required|string',
            'type'        => 'required|string',
            'location'    => 'required|string',
            'experience'  => 'nullable|string',
            'requirements'=> 'nullable|string',
            'benefits'    => 'nullable|string',
            'skills'      => 'nullable|string',
            'salary_min'  => 'nullable|integer|min:0',
            'salary_max'  => 'nullable|integer|min:0',
            'vacancies'   => 'nullable|integer|min:1',
            'deadline'    => 'nullable|date',
            'status'      => 'required|in:open,closed,draft',
        ]);

        Job::create(array_merge($validated, [
            'company_id' => $this->company()->id
        ]));

        return redirect()
            ->route('company.dashboard')
            ->with('success','Job posted successfully!');
    }

    // Edit job
    public function edit(Job $job)
    {
        return view('company.job-form', compact('job'));
    }

    // Update job
    public function update(Request $request, Job $job)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'category'    => 'required|string',
            'type'        => 'required|string',
            'location'    => 'required|string',
            'experience'  => 'nullable|string',
            'requirements'=> 'nullable|string',
            'benefits'    => 'nullable|string',
            'skills'      => 'nullable|string',
            'salary_min'  => 'nullable|integer|min:0',
            'salary_max'  => 'nullable|integer|min:0',
            'vacancies'   => 'nullable|integer|min:1',
            'deadline'    => 'nullable|date',
            'status'      => 'required|in:open,closed,draft',
        ]);

        $job->update($validated);

        return redirect()
            ->route('company.dashboard')
            ->with('success','Job updated successfully!');
    }

    // Delete job
    public function destroy(Job $job)
    {
        $job->delete();
        return back()->with('success','Job deleted.');
    }
}