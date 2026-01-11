<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    public function index()
    {
        $candidates = Candidate::paginate(15);
        return view('candidates.index', compact('candidates'));
    }

    public function create()
    {
        return view('candidates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:candidates,email',
            'phone' => 'required|string|max:20',
            'location' => 'required|string|max:100',
            'current_position' => 'nullable|string|max:100',
            'experience_years' => 'nullable|integer|min:0',
            'qualification_level' => 'required|string|in:High School,Bachelor,Master,PhD',
            'source' => 'required|string|in:Job board,Referral,Direct,LinkedIn',
            'summary' => 'nullable|string',
            'skills' => 'nullable|string',
            'resume_path' => 'nullable|file|mimes:pdf,doc,docx',
            'portfolio_url' => 'nullable|url',
        ]);

        if ($request->hasFile('resume_path')) {
            $validated['resume_path'] = $request->file('resume_path')->store('resumes', 'public');
        }

        Candidate::create($validated);

        return redirect()->route('candidates.index')->with('success', 'Candidate added successfully');
    }

    public function show(Candidate $candidate)
    {
        $candidate->load('applications.jobPosting');
        return view('candidates.show', compact('candidate'));
    }

    public function edit(Candidate $candidate)
    {
        return view('candidates.edit', compact('candidate'));
    }

    public function update(Request $request, Candidate $candidate)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:candidates,email,' . $candidate->id,
            'phone' => 'required|string|max:20',
            'location' => 'required|string|max:100',
            'current_position' => 'nullable|string|max:100',
            'experience_years' => 'nullable|integer|min:0',
            'qualification_level' => 'required|string|in:High School,Bachelor,Master,PhD',
            'source' => 'required|string|in:Job board,Referral,Direct,LinkedIn',
            'summary' => 'nullable|string',
            'skills' => 'nullable|string',
            'status' => 'required|string|in:new,screening,shortlisted,interviewed,offered,hired,rejected',
            'resume_path' => 'nullable|file|mimes:pdf,doc,docx',
            'portfolio_url' => 'nullable|url',
        ]);

        if ($request->hasFile('resume_path')) {
            if ($candidate->resume_path) {
                \Storage::disk('public')->delete($candidate->resume_path);
            }
            $validated['resume_path'] = $request->file('resume_path')->store('resumes', 'public');
        }

        $candidate->update($validated);

        return redirect()->route('candidates.index')->with('success', 'Candidate updated successfully');
    }

    public function updateStatus(Request $request, Candidate $candidate)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:new,screening,shortlisted,interviewed,offered,hired,rejected'
        ]);

        $candidate->update($validated);

        return redirect()->back()->with('success', 'Candidate status updated');
    }

    public function destroy(Candidate $candidate)
    {
        if ($candidate->resume_path) {
            \Storage::disk('public')->delete($candidate->resume_path);
        }
        $candidate->delete();
        return redirect()->route('candidates.index')->with('success', 'Candidate deleted');
    }
}
