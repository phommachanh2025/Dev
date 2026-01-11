<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects
     */
    public function index(Request $request)
    {
        $query = Project::with(['department', 'projectManager']);

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('project_code', 'like', "%{$search}%")
                  ->orWhere('client_name', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');
        $query->orderBy($sortBy, $sortDir);

        $projects = $query->paginate(20);

        // Get filters data
        $departments = Department::all();
        $statuses = ['draft', 'active', 'on_hold', 'completed', 'cancelled'];
        $priorities = ['low', 'medium', 'high', 'urgent'];

        return view('projects.index', compact('projects', 'departments', 'statuses', 'priorities'));
    }

    /**
     * Show the form for creating a new project
     */
    public function create()
    {
        $departments = Department::all();
        $employees = Employee::where('status', 'active')->get();

        return view('projects.create', compact('departments', 'employees'));
    }

    /**
     * Store a newly created project
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'project_manager_id' => 'nullable|exists:employees,id',
            'client_name' => 'nullable|string|max:255',
            'client_contact' => 'nullable|string|max:255',
            'client_email' => 'nullable|email',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:draft,active,on_hold,completed,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'budget' => 'nullable|numeric|min:0',
            'project_location' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $project = Project::create($validated);

            // Add project manager as team member
            if ($project->project_manager_id) {
                $project->addTeamMember(
                    $project->project_manager_id,
                    'project_manager',
                    100
                );
            }

            DB::commit();

            return redirect()->route('projects.show', $project)
                ->with('success', 'ສ້າງໂຄງການສຳເລັດ!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'ເກີດຂໍ້ຜິດພາດ: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified project
     */
    public function show(Project $project)
    {
        $project->load([
            'department',
            'projectManager',
            'activeTeamMembers',
            'tasks' => function($q) {
                $q->whereNull('parent_task_id')->with('assignedEmployee', 'subTasks');
            },
            'milestones',
            'expenses' => function($q) {
                $q->latest()->limit(10);
            },
            'documents' => function($q) {
                $q->where('is_latest', true)->latest()->limit(10);
            },
            'comments' => function($q) {
                $q->whereNull('parent_comment_id')->with('user', 'replies.user')->latest()->limit(20);
            }
        ]);

        // Get statistics
        $stats = [
            'total_tasks' => $project->tasks()->count(),
            'completed_tasks' => $project->tasks()->where('status', 'completed')->count(),
            'overdue_tasks' => $project->tasks()->overdue()->count(),
            'total_hours_logged' => $project->timeLogs()->sum('hours_worked'),
            'total_expenses' => $project->expenses()->approved()->sum('amount'),
            'team_size' => $project->activeTeamMembers()->count(),
        ];

        return view('projects.show', compact('project', 'stats'));
    }

    /**
     * Show the form for editing the specified project
     */
    public function edit(Project $project)
    {
        $departments = Department::all();
        $employees = Employee::where('status', 'active')->get();

        return view('projects.edit', compact('project', 'departments', 'employees'));
    }

    /**
     * Update the specified project
     */
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'project_manager_id' => 'nullable|exists:employees,id',
            'client_name' => 'nullable|string|max:255',
            'client_contact' => 'nullable|string|max:255',
            'client_email' => 'nullable|email',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'actual_start_date' => 'nullable|date',
            'actual_end_date' => 'nullable|date',
            'status' => 'required|in:draft,active,on_hold,completed,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'budget' => 'nullable|numeric|min:0',
            'progress_percentage' => 'nullable|integer|min:0|max:100',
            'project_location' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $project->update($validated);

        return redirect()->route('projects.show', $project)
            ->with('success', 'ອັບເດດໂຄງການສຳເລັດ!');
    }

    /**
     * Remove the specified project
     */
    public function destroy(Project $project)
    {
        try {
            $project->delete();
            return redirect()->route('projects.index')
                ->with('success', 'ລຶບໂຄງການສຳເລັດ!');
        } catch (\Exception $e) {
            return back()->with('error', 'ບໍ່ສາມາດລຶບໂຄງການໄດ້: ' . $e->getMessage());
        }
    }

    /**
     * Assign team member to project
     */
    public function assignTeam(Request $request, Project $project)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'role' => 'required|string|max:255',
            'allocation_percentage' => 'nullable|integer|min:0|max:100',
            'hourly_rate' => 'nullable|numeric|min:0',
        ]);

        try {
            $project->addTeamMember(
                $validated['employee_id'],
                $validated['role'],
                $validated['allocation_percentage'] ?? 100,
                $validated['hourly_rate'] ?? null
            );

            return back()->with('success', 'ເພີ່ມສະມາຊິກທີມສຳເລັດ!');
        } catch (\Exception $e) {
            return back()->with('error', 'ເກີດຂໍ້ຜິດພາດ: ' . $e->getMessage());
        }
    }

    /**
     * Remove team member from project
     */
    public function removeTeam(Request $request, Project $project)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
        ]);

        $project->removeTeamMember($validated['employee_id']);

        return back()->with('success', 'ລຶບສະມາຊິກທີມສຳເລັດ!');
    }

    /**
     * Update project progress
     */
    public function updateProgress(Project $project)
    {
        $project->updateProgress();

        return back()->with('success', 'ອັບເດດຄວາມຄືບໜ້າສຳເລັດ!');
    }
}
