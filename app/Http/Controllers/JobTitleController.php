<?php

namespace App\Http\Controllers;

use App\Models\JobTitle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JobTitleController extends Controller
{
    public function index()
    {
        $jobTitles = JobTitle::orderBy('title')->paginate(15);
        return view('job-titles.index', compact('jobTitles'));
    }

    public function create()
    {
        return view('job-titles.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255|unique:job_titles,title',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        JobTitle::create([
            'title' => $request->title,
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('job-titles.index')
            ->with('success', t('Job Title created successfully'));
    }

    public function show(JobTitle $jobTitle)
    {
        return view('job-titles.show', compact('jobTitle'));
    }

    public function edit(JobTitle $jobTitle)
    {
        return view('job-titles.edit', compact('jobTitle'));
    }

    public function update(Request $request, JobTitle $jobTitle)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255|unique:job_titles,title,' . $jobTitle->id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $jobTitle->update([
            'title' => $request->title,
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('job-titles.index')
            ->with('success', t('Job Title updated successfully'));
    }

    public function destroy(JobTitle $jobTitle)
    {
        $jobTitle->delete();

        return redirect()->route('job-titles.index')
            ->with('success', t('Job Title deleted successfully'));
    }
}
