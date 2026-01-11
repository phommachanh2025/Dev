<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectTask;
use App\Models\Employee;
use Illuminate\Http\Request;

class ProjectTaskController extends Controller
{
    /**
     * Display tasks for a project
     */
    public function index(Project $project)
    {
        $tasks = $project->tasks()
            ->with(['assignedEmployee', 'subTasks'])
            ->whereNull('parent_task_id')
            ->orderBy('created_at', 'desc')
            ->get();

        $employees = $project->activeTeamMembers;

        return view('projects.tasks.index', compact('project', 'tasks', 'employees'));
    }

    /**
     * Store a new task
     */
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'parent_task_id' => 'nullable|exists:project_tasks,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|exists:employees,id',
            'status' => 'required|in:todo,in_progress,review,testing,completed,blocked,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'estimated_hours' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'labels' => 'nullable|array',
        ]);

        $validated['project_id'] = $project->id;

        $task = ProjectTask::create($validated);

        return back()->with('success', 'ສ້າງວຽກສຳເລັດ!');
    }

    /**
     * Update task
     */
    public function update(Request $request, Project $project, ProjectTask $task)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|exists:employees,id',
            'status' => 'sometimes|in:todo,in_progress,review,testing,completed,blocked,cancelled',
            'priority' => 'sometimes|in:low,medium,high,urgent',
            'estimated_hours' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'progress_percentage' => 'nullable|integer|min:0|max:100',
            'notes' => 'nullable|string',
            'blocked_reason' => 'nullable|string',
            'labels' => 'nullable|array',
        ]);

        $task->update($validated);

        // If status changed to completed, mark as completed
        if (isset($validated['status']) && $validated['status'] === 'completed') {
            $task->markAsCompleted();
        }

        return back()->with('success', 'ອັບເດດວຽກສຳເລັດ!');
    }

    /**
     * Delete task
     */
    public function destroy(Project $project, ProjectTask $task)
    {
        $task->delete();
        return back()->with('success', 'ລຶບວຽກສຳເລັດ!');
    }

    /**
     * Assign task to employee
     */
    public function assign(Request $request, Project $project, ProjectTask $task)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
        ]);

        $task->assignTo($validated['employee_id']);

        return back()->with('success', 'ມອບໝາຍວຽກສຳເລັດ!');
    }

    /**
     * Mark task as completed
     */
    public function complete(Project $project, ProjectTask $task)
    {
        $task->markAsCompleted();

        return back()->with('success', 'ເຮັດວຽກສຳເລັດ!');
    }

    /**
     * Get tasks by status (for Kanban board)
     */
    public function byStatus(Project $project, $status)
    {
        $tasks = $project->tasks()
            ->where('status', $status)
            ->with('assignedEmployee')
            ->get();

        return response()->json($tasks);
    }

    /**
     * Get task details with all relationships
     */
    public function show(Project $project, ProjectTask $task)
    {
        $task->load([
            'assignedEmployee',
            'subTasks.assignedEmployee',
            'timeLogs.employee',
            'creator',
            'updater'
        ]);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'task' => $task,
            ]);
        }

        return view('projects.tasks.show', compact('project', 'task'));
    }

    /**
     * Update task status (for Kanban drag & drop)
     */
    public function updateStatus(Request $request, Project $project, ProjectTask $task)
    {
        $validated = $request->validate([
            'status' => 'required|in:todo,in_progress,review,testing,completed,blocked',
        ]);

        $task->update(['status' => $validated['status']]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'ອັບເດດສະຖານະສຳເລັດ!',
                'task' => $task,
            ]);
        }

        return back()->with('success', 'ອັບເດດສະຖານະສຳເລັດ!');
    }
}
