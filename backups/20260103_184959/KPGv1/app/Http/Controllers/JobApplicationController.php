<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\Candidate;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    public function index()
    {
        $applications = JobApplication::with(['candidate', 'jobPosting'])
            ->paginate(15);
        return view('job-applications.index', compact('applications'));
    }

    public function show(JobApplication $jobApplication)
    {
        $jobApplication->load(['candidate', 'jobPosting', 'reviewer']);
        return view('job-applications.show', compact('jobApplication'));
    }

    public function updateStatus(Request $request, JobApplication $jobApplication)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:applied,screening,interview,offer,hired,rejected'
        ]);

        $jobApplication->update([
            'status' => $validated['status'],
            'reviewed_by' => auth()->id(),
            'reviewed_date' => now(),
        ]);

        return redirect()->back()->with('success', 'Application status updated successfully');
    }

    public function approve(Request $request, JobApplication $jobApplication)
    {
        $jobApplication->update([
            'status' => 'offer',
            'reviewed_by' => auth()->id(),
            'reviewed_date' => now(),
        ]);

        return redirect()->back()->with('success', 'Application approved');
    }

    public function reject(Request $request, JobApplication $jobApplication)
    {
        $jobApplication->update([
            'status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_date' => now(),
        ]);

        return redirect()->back()->with('success', 'Application rejected');
    }

    public function scheduleInterview(Request $request, JobApplication $jobApplication)
    {
        $validated = $request->validate([
            'interview_date' => 'required|date',
        ]);

        $jobApplication->update([
            'interview_date' => $validated['interview_date'],
            'status' => 'interview',
        ]);

        return redirect()->back()->with('success', 'Interview scheduled');
    }

    public function destroy(JobApplication $jobApplication)
    {
        $jobApplication->delete();
        return redirect()->route('job-applications.index')->with('success', 'Application deleted');
    }
}
