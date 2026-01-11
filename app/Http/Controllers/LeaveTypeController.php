<?php

namespace App\Http\Controllers;

use App\Models\LeaveType;
use Illuminate\Http\Request;

class LeaveTypeController extends Controller
{
    public function index()
    {
        $leaveTypes = LeaveType::orderBy('name')->paginate(15);
        return view('leave-types.index', compact('leaveTypes'));
    }

    public function create()
    {
        return view('leave-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:leave_types',
            'description' => 'nullable|string',
            'days_per_year' => 'required|integer|min:0',
            'is_paid' => 'boolean',
            'requires_approval' => 'boolean',
            'carry_forward' => 'boolean',
            'is_active' => 'boolean',
        ]);

        // Handle checkbox values (they won't be present if unchecked)
        $validated['is_paid'] = $request->has('is_paid');
        $validated['requires_approval'] = $request->has('requires_approval');
        $validated['carry_forward'] = $request->has('carry_forward');
        $validated['is_active'] = $request->has('is_active');

        LeaveType::create($validated);

        return redirect()->route('leave-types.index')
            ->with('success', t('Leave type created successfully'));
    }

    public function edit(LeaveType $leaveType)
    {
        return view('leave-types.edit', compact('leaveType'));
    }

    public function update(Request $request, LeaveType $leaveType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:leave_types,name,' . $leaveType->id,
            'description' => 'nullable|string',
            'days_per_year' => 'required|integer|min:0',
            'is_paid' => 'boolean',
            'requires_approval' => 'boolean',
            'carry_forward' => 'boolean',
            'is_active' => 'boolean',
        ]);

        // Handle checkbox values
        $validated['is_paid'] = $request->has('is_paid');
        $validated['requires_approval'] = $request->has('requires_approval');
        $validated['carry_forward'] = $request->has('carry_forward');
        $validated['is_active'] = $request->has('is_active');

        $leaveType->update($validated);

        return redirect()->route('leave-types.index')
            ->with('success', t('Leave type updated successfully'));
    }

    public function destroy(LeaveType $leaveType)
    {
        // Check if leave type is being used
        if ($leaveType->leaveRequests()->exists()) {
            return redirect()->route('leave-types.index')
                ->with('error', t('Cannot delete leave type that has associated leave requests'));
        }

        $leaveType->delete();

        return redirect()->route('leave-types.index')
            ->with('success', t('Leave type deleted successfully'));
    }
}
