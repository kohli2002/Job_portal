<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use App\Models\SavedJob;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SavedJobController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['auth', 'role:candidate']);
    // }

    /**
     * Toggle save/unsave a job listing.
     */
    public function toggle(Request $request, JobListing $job): JsonResponse|RedirectResponse
    {
        $user = Auth::user();

        $existed = SavedJob::where('user_id', $user->id)
                            ->where('job_id', $job->id)
                            ->first();

        if ($existed) {
            $existed->delete();
            $saved   = false;
            $message = 'Job removed from saved list.';
        } else {
            SavedJob::create([
                'user_id' => $user->id,
                'job_id'  => $job->id,
            ]);

            $saved   = true;
            $message = 'Job saved successfully!';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'saved'   => $saved,
                'message' => $message,
                'count'   => $user->savedJobs()->count(),
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Remove saved job listing.
     */
    public function destroy(JobListing $job): RedirectResponse
    {
        SavedJob::where('user_id', Auth::id())
                ->where('job_id', $job->id)
                ->delete();

        return back()->with('success', 'Job removed from saved list.');
    }
}