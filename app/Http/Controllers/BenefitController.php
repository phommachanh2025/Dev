<?php

namespace App\Http\Controllers;

use App\Models\Benefit;
use Illuminate\Http\Request;

class BenefitController extends Controller
{
    /**
     * Display a listing of benefits
     */
    public function index(Request $request)
    {
        $query = Benefit::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('frequency')) {
            $query->where('frequency', $request->frequency);
        }
        
        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $benefits = $query->paginate(15);
        return view('benefits.index', compact('benefits'));
    }

    /**
     * Show the form for creating a new benefit
     */
    public function create()
    {
        return view('benefits.create');
    }

    /**
     * Store a newly created benefit in database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'type' => 'required|in:fixed,percentage,variable',
            'amount' => 'required|numeric|min:0',
            'frequency' => 'required|in:monthly,yearly,one_time',
            'is_mandatory' => 'boolean',
            'effective_from' => 'required|date',
            'effective_to' => 'nullable|date|after:effective_from',
        ]);

        $benefit = Benefit::create($validated);

        \App\Models\AuditLog::logAction(
            'create',
            'Benefit',
            $benefit->id,
            $benefit->name,
            null,
            $validated
        );

        return redirect()->route('benefits.show', $benefit)
            ->with('success', 'ສິດປະໂຫຍດບັນທຶກສຳເລັດ');
    }

    /**
     * Display the specified benefit
     */
    public function show(Benefit $benefit)
    {
        return view('benefits.show', compact('benefit'));
    }

    /**
     * Show the form for editing the specified benefit
     */
    public function edit(Benefit $benefit)
    {
        return view('benefits.edit', compact('benefit'));
    }

    /**
     * Update the specified benefit in database
     */
    public function update(Request $request, Benefit $benefit)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'type' => 'required|in:fixed,percentage,variable',
            'amount' => 'required|numeric|min:0',
            'frequency' => 'required|in:monthly,yearly,one_time',
            'is_mandatory' => 'boolean',
            'effective_from' => 'required|date',
            'effective_to' => 'nullable|date|after:effective_from',
        ]);

        $oldValues = $benefit->only(['name', 'type', 'amount', 'frequency', 'is_mandatory']);
        $benefit->update($validated);

        \App\Models\AuditLog::logAction(
            'update',
            'Benefit',
            $benefit->id,
            $benefit->name,
            $oldValues,
            $validated
        );

        return redirect()->route('benefits.show', $benefit)
            ->with('success', 'ແກ້ໄຂສິດປະໂຫຍດສຳເລັດ');
    }

    /**
     * Remove the specified benefit from database
     */
    public function destroy(Benefit $benefit)
    {
        \App\Models\AuditLog::logAction(
            'delete',
            'Benefit',
            $benefit->id,
            $benefit->name
        );

        $benefit->delete();

        return redirect()->route('benefits.index')
            ->with('success', 'ສິດປະໂຫຍດຖືກລຶບແລ້ວ');
    }

    /**
     * Toggle benefit active status
     */
    public function toggleActive(Benefit $benefit)
    {
        $oldStatus = $benefit->is_active;
        $benefit->update(['is_active' => !$benefit->is_active]);

        \App\Models\AuditLog::logAction(
            'update',
            'Benefit',
            $benefit->id,
            $benefit->name,
            ['is_active' => $oldStatus],
            ['is_active' => $benefit->is_active]
        );

        return back()->with('success', 'ສະຖາບັນສິດປະໂຫຍດອັບເດດສຳເລັດ');
    }
}
