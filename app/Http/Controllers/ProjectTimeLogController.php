<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectTask;
use App\Models\ProjectTimeLog;
use App\Models\Employee;
use Illuminate\Http\Request;

class ProjectTimeLogController extends Controller
{
    /**
     * Display time logs for a project
     */
    public function index(Project $project)
    {
        $timeLogs = $project->timeLogs()
            ->with(['employee', 'task'])
            ->latest()
            ->paginate(20);

        $stats = [
            'total_hours' => $project->timeLogs()->sum('hours_worked'),
            'billable_hours' => $project->timeLogs()->where('is_billable', true)->sum('hours_worked'),
            'approved_hours' => $project->timeLogs()->where('approval_status', 'approved')->sum('hours_worked'),
            'pending_approval' => $project->timeLogs()->where('approval_status', 'pending')->count(),
        ];

        $tasks = $project->tasks;
        $employees = $project->activeTeamMembers;

        return view('projects.time-logs.index', compact('project', 'timeLogs', 'stats', 'tasks', 'employees'));
    }

    /**
     * Store a new time log
     */
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'task_id' => 'nullable|exists:project_tasks,id',
            'log_date' => 'required|date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'hours_worked' => 'required|numeric|min:0.1|max:24',
            'description' => 'required|string',
            'is_billable' => 'boolean',
            'billable_rate' => 'nullable|numeric|min:0',
        ]);

        $validated['project_id'] = $project->id;
        $validated['is_billable'] = $request->has('is_billable');
        $validated['approval_status'] = 'pending';

        ProjectTimeLog::create($validated);

        return back()->with('success', 'ບັນທຶກເວລາສຳເລັດ!');
    }

    /**
     * Update time log
     */
    public function update(Request $request, Project $project, ProjectTimeLog $timeLog)
    {
        $validated = $request->validate([
            'employee_id' => 'sometimes|required|exists:employees,id',
            'task_id' => 'nullable|exists:project_tasks,id',
            'log_date' => 'sometimes|required|date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'hours_worked' => 'sometimes|required|numeric|min:0.1|max:24',
            'description' => 'sometimes|required|string',
            'is_billable' => 'boolean',
            'billable_rate' => 'nullable|numeric|min:0',
        ]);

        if ($request->has('is_billable')) {
            $validated['is_billable'] = true;
        }

        $timeLog->update($validated);

        return back()->with('success', 'ອັບເດດບັນທຶກເວລາສຳເລັດ!');
    }

    /**
     * Delete time log
     */
    public function destroy(Project $project, ProjectTimeLog $timeLog)
    {
        $timeLog->delete();
        return back()->with('success', 'ລຶບບັນທຶກເວລາສຳເລັດ!');
    }

    /**
     * Approve time log
     */
    public function approve(Project $project, ProjectTimeLog $timeLog)
    {
        $timeLog->approve();
        return back()->with('success', 'ອະນຸມັດບັນທຶກເວລາສຳເລັດ!');
    }

    /**
     * Reject time log
     */
    public function reject(Request $request, Project $project, ProjectTimeLog $timeLog)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string',
        ]);

        $timeLog->reject($validated['rejection_reason']);

        return back()->with('success', 'ປະຕິເສດບັນທຶກເວລາສຳເລັດ!');
    }
}
