<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectMilestone;
use Illuminate\Http\Request;

class ProjectMilestoneController extends Controller
{
    /**
     * Display milestones for a project
     */
    public function index(Project $project)
    {
        $milestones = $project->milestones()
            ->orderBy('sort_order')
            ->orderBy('due_date')
            ->get();

        $stats = [
            'total_milestones' => $milestones->count(),
            'completed_milestones' => $milestones->where('status', 'completed')->count(),
            'overdue_milestones' => $milestones->where('status', '!=', 'completed')
                ->where('due_date', '<', now())->count(),
        ];

        return view('projects.milestones.index', compact('project', 'milestones', 'stats'));
    }

    /**
     * Store a new milestone
     */
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deliverables' => 'nullable|string',
            'due_date' => 'required|date',
            'status' => 'required|in:not_started,in_progress,completed,delayed',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['project_id'] = $project->id;

        // Auto-set sort_order if not provided
        if (!isset($validated['sort_order'])) {
            $validated['sort_order'] = $project->milestones()->max('sort_order') + 1;
        }

        ProjectMilestone::create($validated);

        return back()->with('success', 'ສ້າງ Milestone ສຳເລັດ!');
    }

    /**
     * Update milestone
     */
    public function update(Request $request, Project $project, ProjectMilestone $milestone)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'deliverables' => 'nullable|string',
            'due_date' => 'sometimes|required|date',
            'status' => 'sometimes|required|in:not_started,in_progress,completed,delayed',
            'sort_order' => 'nullable|integer|min:0',
            'completion_percentage' => 'nullable|integer|min:0|max:100',
        ]);

        // If status changed to completed, set completed_at
        if (isset($validated['status']) && $validated['status'] === 'completed' && !$milestone->completed_at) {
            $validated['completed_at'] = now();
            $validated['completion_percentage'] = 100;
        }

        // If status changed from completed, clear completed_at
        if (isset($validated['status']) && $validated['status'] !== 'completed' && $milestone->completed_at) {
            $validated['completed_at'] = null;
        }

        $milestone->update($validated);

        return back()->with('success', 'ອັບເດດ Milestone ສຳເລັດ!');
    }

    /**
     * Delete milestone
     */
    public function destroy(Project $project, ProjectMilestone $milestone)
    {
        $milestone->delete();
        return back()->with('success', 'ລຶບ Milestone ສຳເລັດ!');
    }

    /**
     * Mark milestone as completed
     */
    public function complete(Project $project, ProjectMilestone $milestone)
    {
        $milestone->update([
            'status' => 'completed',
            'completed_at' => now(),
            'completion_percentage' => 100,
        ]);

        return back()->with('success', 'ເຮັດ Milestone ສຳເລັດ!');
    }

    /**
     * Reorder milestones
     */
    public function reorder(Request $request, Project $project)
    {
        $validated = $request->validate([
            'milestones' => 'required|array',
            'milestones.*.id' => 'required|exists:project_milestones,id',
            'milestones.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($validated['milestones'] as $milestoneData) {
            ProjectMilestone::where('id', $milestoneData['id'])
                ->update(['sort_order' => $milestoneData['sort_order']]);
        }

        return back()->with('success', 'ຈັດລຳດັບ Milestones ສຳເລັດ!');
    }
}
