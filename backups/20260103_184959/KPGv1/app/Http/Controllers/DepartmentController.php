<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with(['manager', 'parentDepartment', 'employees'])
                                 ->withCount('employees')
                                 ->paginate(12);
        
        // Calculate stats
        $stats = [
            'total_departments' => Department::count(),
            'total_employees' => Employee::count(),
            'department_heads' => Department::whereNotNull('manager_id')->count(),
            'avg_department_size' => round(Employee::count() / max(Department::count(), 1), 1)
        ];
        
        return view('departments.index', compact('departments', 'stats'));
    }

    public function create()
    {
        $parentDepartments = Department::active()->get();
        $managers = Employee::where('status', 'active')->get();
        
        return view('departments.create', compact('parentDepartments', 'managers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'manager_id' => 'nullable|exists:employees,id',
            'parent_department_id' => 'nullable|exists:departments,id',
            'budget' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        Department::create($validated);

        return redirect()->route('departments.index')
                        ->with('success', 'Department created successfully.');
    }

    public function show(Department $department)
    {
        $department->load(['manager', 'parentDepartment', 'subDepartments', 'employees.user', 'positions']);
        
        return view('departments.show', compact('department'));
    }

    public function edit(Department $department)
    {
        $parentDepartments = Department::active()->where('id', '!=', $department->id)->get();
        $managers = Employee::where('status', 'active')->get();
        
        return view('departments.edit', compact('department', 'parentDepartments', 'managers'));
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'manager_id' => 'nullable|exists:employees,id',
            'parent_department_id' => 'nullable|exists:departments,id',
            'budget' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $department->update($validated);

        return redirect()->route('departments.show', $department)
                        ->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        if ($department->employees()->count() > 0) {
            return redirect()->route('departments.index')
                           ->with('error', 'Cannot delete department with assigned employees.');
        }

        $department->delete();

        return redirect()->route('departments.index')
                        ->with('success', 'Department deleted successfully.');
    }
}