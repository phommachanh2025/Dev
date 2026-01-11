<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectMilestone;
use Illuminate\Http\Request;

class ProjectMilestoneController extends Controller
{
    /**
     * Display a listing of milestones for a project
     */
    public function index(Project $project)
    {
        $milestones = $project->milestones()
            ->orderBy('due_date')
            ->get();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'milestones' => $milestones,
            ]);
        }

        return view('projects.milestones.index', compact('project', 'milestones'));
    }

    /**
     * Store a newly created milestone
     */
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deliverables' => 'nullable|string',
            'due_date' => 'required|date',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'completion_percentage' => 'nullable|integer|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        $milestone = $project->milestones()->create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'milestone' => $milestone,
                'message' => t('Milestone created successfully'),
            ]);
        }

        return back()->with('success', t('Milestone created successfully'));
    }

    /**
     * Display the specified milestone
     */
    public function show(Project $project, ProjectMilestone $milestone)
    {
        $milestone->load(['creator', 'updater']);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'milestone' => $milestone,
            ]);
        }

        return view('projects.milestones.show', compact('project', 'milestone'));
    }

    /**
     * Update the specified milestone
     */
    public function update(Request $request, Project $project, ProjectMilestone $milestone)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deliverables' => 'nullable|string',
            'due_date' => 'required|date',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'completion_percentage' => 'nullable|integer|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        $milestone->update($validated);

        // Auto-complete if percentage is 100
        if ($validated['completion_percentage'] == 100 && $milestone->status !== 'completed') {
            $milestone->markAsCompleted();
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'milestone' => $milestone->fresh(),
                'message' => t('Milestone updated successfully'),
            ]);
        }

        return back()->with('success', t('Milestone updated successfully'));
    }

    /**
     * Remove the specified milestone
     */
    public function destroy(Request $request, Project $project, ProjectMilestone $milestone)
    {
        $milestone->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => t('Milestone deleted successfully'),
            ]);
        }

        return back()->with('success', t('Milestone deleted successfully'));
    }

    /**
     * Mark milestone as completed
     */
    public function complete(Project $project, ProjectMilestone $milestone)
    {
        $milestone->markAsCompleted();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'milestone' => $milestone->fresh(),
                'message' => t('Milestone marked as completed'),
            ]);
        }

        return back()->with('success', t('Milestone marked as completed'));
    }

    /**
     * Update milestone progress
     */
    public function updateProgress(Request $request, Project $project, ProjectMilestone $milestone)
    {
        $validated = $request->validate([
            'completion_percentage' => 'required|integer|min:0|max:100',
        ]);

        $milestone->update($validated);

        // Auto-complete if percentage is 100
        if ($validated['completion_percentage'] == 100 && $milestone->status !== 'completed') {
            $milestone->markAsCompleted();
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'milestone' => $milestone->fresh(),
                'message' => t('Progress updated successfully'),
            ]);
        }

        return back()->with('success', t('Progress updated successfully'));
    }
}
