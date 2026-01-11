<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Response;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        // Get departments for filter dropdown
        $departments = Department::all();
        
        $query = Employee::with(['department', 'manager']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('employment_type')) {
            $query->where('employment_type', $request->employment_type);
        }

        $employees = $query->paginate(15);

        return view('employees.index', compact('employees', 'departments'));
    }

    public function create()
    {
        $departments = Department::active()->get();
        $managers = Employee::where('status', 'active')->get();
        $jobTitles = \App\Models\JobTitle::where('is_active', true)->get();
        $employmentTypes = \App\Models\EmploymentType::where('is_active', true)->get();
        $countries = \App\Models\Country::where('is_active', true)->get();
        $banks = \App\Models\Bank::where('is_active', true)->orderBy('name')->get();

        return view('employees.create', compact('departments', 'managers', 'jobTitles', 'employmentTypes', 'countries', 'banks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:employees,email',
            'phone' => 'required|string|max:255',
            'address' => 'required|string',
            'country_id' => 'nullable|exists:countries,id',
            'province_id' => 'nullable|exists:provinces,id',
            'district_id' => 'nullable|exists:districts,id',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'national_id' => 'nullable|string|unique:employees,national_id',
            'passport_number' => 'nullable|string',
            'marital_status' => 'nullable|in:single,married,divorced,widowed',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:255',
            'emergency_contact_relationship' => 'nullable|string|max:255',
            'hire_date' => 'required|date',
            'probation_end_date' => 'nullable|date|after:hire_date',
            'employment_type_id' => 'required|exists:employment_types,id',
            'job_title_id' => 'required|exists:job_titles,id',
            'department_id' => 'nullable|exists:departments,id',
            'manager_id' => 'nullable|exists:employees,id',
            'salary_amount' => 'nullable|numeric|min:0',
            'salary_currency' => 'nullable|in:LAK,USD,THB',
            'bank_account_number' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:255',
            'social_security_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'create_user_account' => 'boolean',
            'user_role' => 'required_if:create_user_account,true|in:admin,hr_manager,hr_staff,manager,employee,viewer',
            'password' => 'required_if:create_user_account,true|min:8',
        ]);

        $employee = Employee::create($validated);

        if ($request->create_user_account) {
            $user = User::create([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'role' => $validated['user_role'],
                'is_active' => true,
            ]);

            $employee->update(['user_id' => $user->id]);
        }

        return redirect()->route('employees.index')
                        ->with('success', 'Employee created successfully.');
    }

    public function show(Employee $employee)
    {
        $employee->load(['department', 'manager', 'subordinates', 'user', 'leaveRequests.leaveType', 'attendance', 'documents']);
        
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $departments = Department::active()->get();
        $managers = Employee::where('status', 'active')->where('id', '!=', $employee->id)->get();
        $jobTitles = \App\Models\JobTitle::where('is_active', true)->get();
        $employmentTypes = \App\Models\EmploymentType::where('is_active', true)->get();
        $countries = \App\Models\Country::where('is_active', true)->get();
        $provinces = $employee->country_id ? \App\Models\Province::where('country_id', $employee->country_id)->where('is_active', true)->get() : collect();
        $districts = $employee->province_id ? \App\Models\District::where('province_id', $employee->province_id)->where('is_active', true)->get() : collect();
        $banks = \App\Models\Bank::where('is_active', true)->orderBy('name')->get();

        return view('employees.edit', compact('employee', 'departments', 'managers', 'jobTitles', 'employmentTypes', 'countries', 'provinces', 'districts', 'banks'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:employees,email,' . $employee->id,
            'phone' => 'required|string|max:255',
            'address' => 'required|string',
            'country_id' => 'nullable|exists:countries,id',
            'province_id' => 'nullable|exists:provinces,id',
            'district_id' => 'nullable|exists:districts,id',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'national_id' => 'nullable|string|unique:employees,national_id,' . $employee->id,
            'passport_number' => 'nullable|string',
            'marital_status' => 'nullable|in:single,married,divorced,widowed',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:255',
            'emergency_contact_relationship' => 'nullable|string|max:255',
            'hire_date' => 'required|date',
            'probation_end_date' => 'nullable|date|after:hire_date',
            'employment_type_id' => 'required|exists:employment_types,id',
            'job_title_id' => 'required|exists:job_titles,id',
            'department_id' => 'nullable|exists:departments,id',
            'manager_id' => 'nullable|exists:employees,id',
            'salary_amount' => 'nullable|numeric|min:0',
            'salary_currency' => 'nullable|in:LAK,USD,THB',
            'bank_account_number' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:255',
            'social_security_number' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive,terminated,resigned,on_leave',
            'termination_date' => 'nullable|date',
            'termination_reason' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $employee->update($validated);

        if ($employee->user) {
            $employee->user->update([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'is_active' => $validated['status'] === 'active',
            ]);
        }

        return redirect()->route('employees.show', $employee)
                        ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->user) {
            $employee->user->delete();
        }
        
        $employee->delete();

        return redirect()->route('employees.index')
                        ->with('success', 'Employee deleted successfully.');
    }

    public function export(Request $request)
    {
        $query = Employee::with(['department', 'user']);

        // Apply same filters as index page
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('employment_type')) {
            $query->where('employment_type', $request->employment_type);
        }

        $employees = $query->orderBy('employee_code')->get();

        // Generate CSV content
        $csvData = [];
        $csvData[] = [
            'Employee Code',
            'First Name', 
            'Last Name',
            'Email',
            'Phone',
            'Department',
            'Job Title',
            'Employment Type',
            'Hire Date',
            'Salary Amount',
            'Status',
            'Address',
            'Date of Birth',
            'Gender',
            'Emergency Contact',
            'Emergency Phone'
        ];

        foreach ($employees as $employee) {
            $csvData[] = [
                $employee->employee_code,
                $employee->first_name,
                $employee->last_name,
                $employee->email,
                $employee->phone,
                $employee->department->name ?? 'No Department',
                $employee->job_title,
                ucfirst($employee->employment_type),
                $employee->hire_date ? $employee->hire_date->format('Y-m-d') : '',
                $employee->salary_amount,
                ucfirst($employee->status),
                $employee->address,
                $employee->date_of_birth ? $employee->date_of_birth->format('Y-m-d') : '',
                ucfirst($employee->gender ?? ''),
                $employee->emergency_contact_name,
                $employee->emergency_contact_phone
            ];
        }

        // Create CSV response
        $filename = 'employees_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        $response = new Response();
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $filename . '"');

        // Generate CSV content
        $handle = fopen('php://temp', 'r+');
        foreach ($csvData as $row) {
            fputcsv($handle, $row, ',', '"', '\\');
        }
        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);

        $response->setContent($csvContent);

        return $response;
    }
}