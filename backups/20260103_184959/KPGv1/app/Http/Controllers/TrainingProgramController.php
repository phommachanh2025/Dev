<?php

namespace App\Http\Controllers;

use App\Models\TrainingProgram;
use Illuminate\Http\Request;

class TrainingProgramController extends Controller
{
    public function index()
    {
        $programs = TrainingProgram::paginate(15);
        return view('training-programs.index', compact('programs'));
    }

    public function create()
    {
        return view('training-programs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'trainer' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'max_participants' => 'nullable|integer|min:1',
            'cost' => 'nullable|numeric|min:0',
            'status' => 'in:planned,ongoing,completed,cancelled',
        ]);

        TrainingProgram::create($validated);
        return redirect()->route('training-programs.index')->with('success', 'Training program created successfully');
    }

    public function show(TrainingProgram $trainingProgram)
    {
        return view('training-programs.show', compact('trainingProgram'));
    }

    public function edit(TrainingProgram $trainingProgram)
    {
        return view('training-programs.edit', compact('trainingProgram'));
    }

    public function update(Request $request, TrainingProgram $trainingProgram)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'trainer' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'max_participants' => 'nullable|integer|min:1',
            'cost' => 'nullable|numeric|min:0',
            'status' => 'in:planned,ongoing,completed,cancelled',
        ]);

        $trainingProgram->update($validated);
        return redirect()->route('training-programs.show', $trainingProgram)->with('success', 'Training program updated successfully');
    }

    public function destroy(TrainingProgram $trainingProgram)
    {
        $trainingProgram->delete();
        return redirect()->route('training-programs.index')->with('success', 'Training program deleted successfully');
    }

    public function enroll(Request $request, TrainingProgram $trainingProgram)
    {
        // Employee enrollment in training
        return redirect()->route('training-programs.show', $trainingProgram)->with('success', 'Enrolled successfully');
    }

    public function unenroll(Request $request, TrainingProgram $trainingProgram)
    {
        // Employee unenrollment from training
        return redirect()->route('training-programs.show', $trainingProgram)->with('success', 'Unenrolled successfully');
    }
}
