<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Job; // FIXED: Use Career instead of Careers
use App\Models\Application;

class JobController extends Controller
{
    public function myApplications()
    {
        try {
            $applications = auth()->user()->applications()
                ->with('job')
                ->latest()
                ->paginate(10);

            return view('user.careers.my-applications', compact('applications'));
        } catch (\Exception $e) {
            Log::error('Error fetching applications: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Unable to fetch applications.');
        }
    }

    public function savedJobs()
    {
        try {
            $savedJobs = auth()->user()->savedJobs()
                ->latest('saved_jobs.created_at')
                ->paginate(10);
            return view('user.careers.savedJobs', compact('savedJobs'));
        } catch (\Exception $e) {
            Log::error('Error fetching saved jobs: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Unable to fetch saved jobs.');
        }
    }

       public function toggleSave(Request $request)
{
    try {
        $request->validate([
            'job_id' => 'required|exists:job,id'
        ]);

        $user = auth()->user();
        $jobId = $request->job_id; 

            $career = Job::findOrFail($jobId);
        DB::beginTransaction();

        $isSaved = $user->savedJobs()->where('job_id', $jobId)->exists();

        if ($isSaved) {
            // ✅ Remove the job from saved list
            $user->savedJobs()->detach($jobId);
            $saved = false;
            $message = 'Job removed from saved!';
        } else {
            // ✅ Add to saved jobs
            $user->savedJobs()->attach($jobId);
            $saved = true;
            $message = 'Job saved successfully!';
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'saved' => $saved,
            'message' => $message
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Invalid job ID.'
        ], 422);
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error toggling saved job: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while saving the job.'
        ], 500);
    }
}


    public function destroy($id)
    {
        try {
            $user = auth()->user();
             
            // Verify the job exists in user's saved jobs
            if (!$user->savedJobs()->where('job_id', $id)->exists()) {
                return redirect()->back()->with('error', 'Job not found in your saved list.');
            }

            $user->savedJobs()->detach($id);

            return redirect()->back()->with('success', 'Job removed from saved list!');
        } catch (\Exception $e) {
            Log::error('Error removing saved job: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Unable to remove job from saved list.');
        }
    }
}
