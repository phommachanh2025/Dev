<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use Illuminate\Http\Request;

class JobPostingController extends Controller
{
    public function index()
    {
        $jobPostings = JobPosting::with('createdBy')
            ->paginate(15);
        return view('job-postings.index', compact('jobPostings'));
    }

    public function create()
    {
        return view('job-postings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'department' => 'required|string|max:100',
            'position_type' => 'required|string|in:Full-time,Part-time,Contract',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0',
            'posted_date' => 'required|date',
            'closing_date' => 'nullable|date|after:posted_date',
            'status' => 'required|string|in:active,closed,archived',
            'vacancy_count' => 'required|integer|min:1',
        ]);

        $validated['created_by'] = auth()->id();

        JobPosting::create($validated);

        return redirect()->route('job-postings.index')->with('success', 'Job posting created successfully');
    }

    public function show(JobPosting $jobPosting)
    {
        $jobPosting->load(['createdBy', 'applications' => function($q) {
            $q->with('candidate', 'reviewer');
        }]);
        return view('job-postings.show', compact('jobPosting'));
    }

    public function edit(JobPosting $jobPosting)
    {
        return view('job-postings.edit', compact('jobPosting'));
    }

    public function update(Request $request, JobPosting $jobPosting)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'department' => 'required|string|max:100',
            'position_type' => 'required|string|in:Full-time,Part-time,Contract',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0',
            'posted_date' => 'required|date',
            'closing_date' => 'nullable|date|after:posted_date',
            'status' => 'required|string|in:active,closed,archived',
            'vacancy_count' => 'required|integer|min:1',
        ]);

        $jobPosting->update($validated);

        return redirect()->route('job-postings.index')->with('success', 'Job posting updated successfully');
    }

    public function destroy(JobPosting $jobPosting)
    {
        $jobPosting->delete();
        return redirect()->route('job-postings.index')->with('success', 'Job posting deleted');
    }

    public function close(JobPosting $jobPosting)
    {
        $jobPosting->update(['status' => 'closed']);
        return redirect()->back()->with('success', 'Job posting closed');
    }

    public function reopen(JobPosting $jobPosting)
    {
        $jobPosting->update(['status' => 'active']);
        return redirect()->back()->with('success', 'Job posting reopened');
    }
}
