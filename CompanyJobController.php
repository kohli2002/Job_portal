<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\JobListing;   // ✅ changed
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyJobController extends Controller
{
    private function getCompany()
    {
        return Auth::user()->company;
    }

    public function dashboard()
    {
        $company = $this->getCompany();

        $jobs = $company
            ? JobListing::where('company_id', $company->id)
                ->withCount('applications')
                ->latest()
                ->get()
            : collect();

        $activeJobs = $jobs->where('status','open')->count();

        $totalApplications = $company
            ? Application::whereIn('job_id', $jobs->pluck('id'))->count()
            : 0;

        $hiredCount = $company
            ? Application::whereIn('job_id', $jobs->pluck('id'))
                ->where('status','hired')
                ->count()
            : 0;

        return view('company.dashboard',
            compact('jobs','activeJobs','totalApplications','hiredCount')
        );
    }

    public function index()
    {
        $jobs = JobListing::where('company_id',$this->getCompany()->id)
            ->withCount('applications')
            ->latest()
            ->paginate(10);

        return view('company.jobs.index', compact('jobs'));
    }

    public function create()
    {
        return view('company.job-form');
    }

    // ✅ STORE
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'required|string',
            'category'     => 'required|string',
            'type'         => 'required|string',
            'location'     => 'required|string',
            'experience'   => 'nullable|string',
            'requirements' => 'nullable|string',
            'benefits'     => 'nullable|string',
            'skills'       => 'nullable|string',
            'salary_min'   => 'nullable|integer|min:0',
            'salary_max'   => 'nullable|integer|min:0',
            'vacancies'    => 'nullable|integer|min:1',
            'deadline'     => 'nullable|date',
            'status'       => 'required|in:open,closed,draft',
        ]);

        JobListing::create([
            'company_id'   => $this->getCompany()->id,
            ...$validated
        ]);

        return redirect()
            ->route('company.dashboard')
            ->with('success','Job posted successfully!');
    }

    // ✅ EDIT
    public function edit(JobListing $job)
    {
        return view('company.job-form', compact('job'));
    }

    // ✅ UPDATE
    public function update(Request $request, JobListing $job)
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

    // ✅ DELETE
    public function destroy(JobListing $job)
    {
        $job->delete();

        return back()->with('success','Job deleted successfully!');
    }
}