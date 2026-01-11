<?php

namespace App\Http\Controllers;

use App\Models\Deduction;
use Illuminate\Http\Request;

class DeductionController extends Controller
{
    /**
     * Display a listing of deductions
     */
    public function index(Request $request)
    {
        $query = Deduction::latest();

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

        $deductions = $query->paginate(15);
        return view('deductions.index', compact('deductions'));
    }

    /**
     * Show the form for creating a new deduction
     */
    public function create()
    {
        return view('deductions.create');
    }

    /**
     * Store a newly created deduction in database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'type' => 'required|in:fixed,percentage,progressive',
            'amount' => 'required|numeric|min:0',
            'frequency' => 'required|in:monthly,yearly',
            'calculation_rule' => 'nullable|string|max:500',
            'is_mandatory' => 'boolean',
            'effective_from' => 'required|date',
            'effective_to' => 'nullable|date|after:effective_from',
        ]);

        $deduction = Deduction::create($validated);

        \App\Models\AuditLog::logAction(
            'create',
            'Deduction',
            $deduction->id,
            $deduction->name,
            null,
            $validated
        );

        return redirect()->route('deductions.show', $deduction)
            ->with('success', 'ຕັດຫຼຸ້ບັນທຶກສຳເລັດ');
    }

    /**
     * Display the specified deduction
     */
    public function show(Deduction $deduction)
    {
        return view('deductions.show', compact('deduction'));
    }

    /**
     * Show the form for editing the specified deduction
     */
    public function edit(Deduction $deduction)
    {
        return view('deductions.edit', compact('deduction'));
    }

    /**
     * Update the specified deduction in database
     */
    public function update(Request $request, Deduction $deduction)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'type' => 'required|in:fixed,percentage,progressive',
            'amount' => 'required|numeric|min:0',
            'frequency' => 'required|in:monthly,yearly',
            'calculation_rule' => 'nullable|string|max:500',
            'is_mandatory' => 'boolean',
            'effective_from' => 'required|date',
            'effective_to' => 'nullable|date|after:effective_from',
        ]);

        $oldValues = $deduction->only(['name', 'type', 'amount', 'frequency', 'is_mandatory']);
        $deduction->update($validated);

        \App\Models\AuditLog::logAction(
            'update',
            'Deduction',
            $deduction->id,
            $deduction->name,
            $oldValues,
            $validated
        );

        return redirect()->route('deductions.show', $deduction)
            ->with('success', 'ແກ້ໄຂຕັດຫຼຸ້ສຳເລັດ');
    }

    /**
     * Remove the specified deduction from database
     */
    public function destroy(Deduction $deduction)
    {
        \App\Models\AuditLog::logAction(
            'delete',
            'Deduction',
            $deduction->id,
            $deduction->name
        );

        $deduction->delete();

        return redirect()->route('deductions.index')
            ->with('success', 'ຕັດຫຼຸ້ຖືກລຶບແລ້ວ');
    }

    /**
     * Toggle deduction active status
     */
    public function toggleActive(Deduction $deduction)
    {
        $oldStatus = $deduction->is_active;
        $deduction->update(['is_active' => !$deduction->is_active]);

        \App\Models\AuditLog::logAction(
            'update',
            'Deduction',
            $deduction->id,
            $deduction->name,
            ['is_active' => $oldStatus],
            ['is_active' => $deduction->is_active]
        );

        return back()->with('success', 'ສະຖາບັນຕັດຫຼຸ້ອັບເດດສຳເລັດ');
    }
}
