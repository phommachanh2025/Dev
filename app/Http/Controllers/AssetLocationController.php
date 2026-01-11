<?php

namespace App\Http\Controllers;

use App\Models\AssetLocation;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;

class AssetLocationController extends Controller
{
    public function index(Request $request)
    {
        $query = AssetLocation::with(['department', 'responsiblePerson']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('building', 'like', '%' . $request->search . '%')
                  ->orWhere('floor', 'like', '%' . $request->search . '%')
                  ->orWhere('room', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $locations = $query->latest()->paginate(20);
        $departments = Department::all();

        return view('asset-locations.index', compact('locations', 'departments'));
    }

    public function create()
    {
        $departments = Department::all();
        $employees = Employee::all();
        return view('asset-locations.create', compact('departments', 'employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'building' => 'nullable|string|max:255',
            'floor' => 'nullable|string|max:255',
            'room' => 'nullable|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'responsible_person_id' => 'nullable|exists:employees,id',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        AssetLocation::create($validated);

        return redirect()->route('asset-locations.index')
            ->with('success', 'Asset location created successfully.');
    }

    public function show(AssetLocation $assetLocation)
    {
        $assetLocation->load(['department', 'responsiblePerson', 'assets']);
        return view('asset-locations.show', compact('assetLocation'));
    }

    public function edit(AssetLocation $assetLocation)
    {
        $departments = Department::all();
        $employees = Employee::all();
        return view('asset-locations.edit', compact('assetLocation', 'departments', 'employees'));
    }

    public function update(Request $request, AssetLocation $assetLocation)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'building' => 'nullable|string|max:255',
            'floor' => 'nullable|string|max:255',
            'room' => 'nullable|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'responsible_person_id' => 'nullable|exists:employees,id',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $assetLocation->update($validated);

        return redirect()->route('asset-locations.index')
            ->with('success', 'Asset location updated successfully.');
    }

    public function destroy(AssetLocation $assetLocation)
    {
        if ($assetLocation->assets()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete location with existing assets.'
            ], 400);
        }

        $assetLocation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Asset location deleted successfully.'
        ]);
    }
}
