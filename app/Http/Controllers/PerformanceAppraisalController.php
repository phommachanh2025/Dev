<?php

namespace App\Http\Controllers;

use App\Models\PerformanceAppraisal;
use App\Models\User;
use Illuminate\Http\Request;

class PerformanceAppraisalController extends Controller
{
    public function index()
    {
        $appraisals = PerformanceAppraisal::with(['employee', 'appraiser'])->paginate(15);
        return view('performance-appraisals.index', compact('appraisals'));
    }

    public function create()
    {
        $employees = User::where('role', 'employee')->get();
        return view('performance-appraisals.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'period' => 'required|string|max:255',
            'rating' => 'nullable|numeric|min:0|max:5',
            'comments' => 'nullable|string',
            'status' => 'in:draft,pending,completed,rejected',
        ]);

        $validated['appraiser_id'] = auth()->id();
        PerformanceAppraisal::create($validated);
        return redirect()->route('performance-appraisals.index')->with('success', 'Appraisal created successfully');
    }

    public function show(PerformanceAppraisal $performanceAppraisal)
    {
        return view('performance-appraisals.show', compact('performanceAppraisal'));
    }

    public function edit(PerformanceAppraisal $performanceAppraisal)
    {
        $employees = User::where('role', 'employee')->get();
        return view('performance-appraisals.edit', compact('performanceAppraisal', 'employees'));
    }

    public function update(Request $request, PerformanceAppraisal $performanceAppraisal)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'period' => 'required|string|max:255',
            'rating' => 'nullable|numeric|min:0|max:5',
            'comments' => 'nullable|string',
            'status' => 'in:draft,pending,completed,rejected',
        ]);

        $performanceAppraisal->update($validated);
        return redirect()->route('performance-appraisals.show', $performanceAppraisal)->with('success', 'Appraisal updated successfully');
    }

    public function destroy(PerformanceAppraisal $performanceAppraisal)
    {
        $performanceAppraisal->delete();
        return redirect()->route('performance-appraisals.index')->with('success', 'Appraisal deleted successfully');
    }

    public function submit(Request $request, PerformanceAppraisal $performanceAppraisal)
    {
        $performanceAppraisal->update(['status' => 'pending']);
        return redirect()->route('performance-appraisals.show', $performanceAppraisal)->with('success', 'Appraisal submitted for review');
    }

    public function approve(Request $request, PerformanceAppraisal $performanceAppraisal)
    {
        $performanceAppraisal->update(['status' => 'completed']);
        return redirect()->route('performance-appraisals.show', $performanceAppraisal)->with('success', 'Appraisal approved');
    }

    public function reject(Request $request, PerformanceAppraisal $performanceAppraisal)
    {
        $performanceAppraisal->update(['status' => 'rejected']);
        return redirect()->route('performance-appraisals.show', $performanceAppraisal)->with('success', 'Appraisal rejected');
    }
}
