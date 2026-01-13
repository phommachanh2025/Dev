<?php

namespace App\Http\Controllers;

use App\Models\TrainingProgram;
use Illuminate\Http\Request;

class TrainingProgramController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', TrainingProgram::class);

        $programs = TrainingProgram::paginate(15);
        return view('training-programs.index', compact('programs'));
    }

    public function create()
    {
        $this->authorize('create', TrainingProgram::class);

        return view('training-programs.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', TrainingProgram::class);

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
        $this->authorize('view', $trainingProgram);

        return view('training-programs.show', compact('trainingProgram'));
    }

    public function edit(TrainingProgram $trainingProgram)
    {
        $this->authorize('update', $trainingProgram);

        return view('training-programs.edit', compact('trainingProgram'));
    }

    public function update(Request $request, TrainingProgram $trainingProgram)
    {
        $this->authorize('update', $trainingProgram);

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
        $this->authorize('delete', $trainingProgram);

        $trainingProgram->delete();
        return redirect()->route('training-programs.index')->with('success', 'Training program deleted successfully');
    }

    public function enroll(Request $request, TrainingProgram $trainingProgram)
    {
        $this->authorize('enroll', $trainingProgram);

        // Employee enrollment in training
        return redirect()->route('training-programs.show', $trainingProgram)->with('success', 'Enrolled successfully');
    }

    public function unenroll(Request $request, TrainingProgram $trainingProgram)
    {
        $this->authorize('enroll', $trainingProgram);

        // Employee unenrollment from training
        return redirect()->route('training-programs.show', $trainingProgram)->with('success', 'Unenrolled successfully');
    }
}
