<?php

namespace App\Http\Controllers;

use App\Models\FinalSettlement;
use App\Models\Resignation;
use App\Models\Department;
use Illuminate\Http\Request;

class FinalSettlementController extends Controller
{
    /**
     * Display a listing of final settlements.
     */
    public function index(Request $request)
    {
        $departments = Department::all();
        $query = FinalSettlement::with(['resignation.employee', 'approvedBy'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('resignation', function ($q) use ($search) {
                $q->whereHas('employee', function ($q2) use ($search) {
                    $q2->where('first_name', 'like', "%{$search}%")
                       ->orWhere('last_name', 'like', "%{$search}%")
                       ->orWhere('employee_code', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('department')) {
            $query->whereHas('resignation', function ($q) use ($request) {
                $q->whereHas('employee', function ($q2) use ($request) {
                    $q2->where('department_id', $request->department);
                });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $finalSettlements = $query->paginate(15);
        
        // Get resignations without final settlements for dropdown
        $pendingResignations = Resignation::doesntHave('finalSettlement')
            ->with('employee')
            ->where('status', 'approved')
            ->get();

        return view('final-settlements.index', compact('finalSettlements', 'departments', 'pendingResignations'));
    }

    /**
     * Show pending final settlements.
     */
    public function pending(Request $request)
    {
        $departments = Department::all();
        $query = FinalSettlement::where('status', '!=', 'paid')
            ->with(['resignation.employee', 'approvedBy'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('resignation', function ($q) use ($search) {
                $q->whereHas('employee', function ($q2) use ($search) {
                    $q2->where('first_name', 'like', "%{$search}%")
                       ->orWhere('last_name', 'like', "%{$search}%")
                       ->orWhere('employee_code', 'like', "%{$search}%");
                });
            });
        }

        $finalSettlements = $query->paginate(15);

        return view('final-settlements.pending', compact('finalSettlements', 'departments'));
    }

    /**
     * Show the form for creating final settlement
     */
    public function create(Resignation $resignation)
    {
        if ($resignation->finalSettlement) {
            return redirect()->route('resignations.show', $resignation)
                ->with('warning', 'ຕົກລົງສິ້ນສຸດມີຢູ່ແລ້ວ');
        }

        if ($resignation->status !== 'approved') {
            return redirect()->route('resignations.show', $resignation)
                ->with('warning', 'ອະນຸມັດຕ້ອງກ່ອນ');
        }

        $employee = $resignation->employee;

        return view('final-settlements.create', compact('resignation', 'employee'));
    }

    /**
     * Store final settlement
     */
    public function store(Request $request, Resignation $resignation)
    {
        if ($resignation->finalSettlement) {
            return redirect()->route('resignations.show', $resignation)
                ->with('warning', 'ຕົກລົງສິ້ນສຸດມີຢູ່ແລ້ວ');
        }

        $validated = $request->validate([
            'settlement_date' => 'required|date',
            'basic_salary' => 'required|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'outstanding_leave_payout' => 'nullable|numeric|min:0',
            'gratuity' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Calculate total payout
        $totalPayout = ($validated['basic_salary'] ?? 0) +
                      ($validated['allowances'] ?? 0) +
                      ($validated['outstanding_leave_payout'] ?? 0) +
                      ($validated['gratuity'] ?? 0) -
                      ($validated['deductions'] ?? 0);

        $validated['total_payout'] = max(0, $totalPayout);
        $validated['payment_status'] = 'pending';

        $finalSettlement = $resignation->finalSettlement()->create($validated);

        \App\Models\AuditLog::logAction(
            'create',
            'FinalSettlement',
            $finalSettlement->id,
            "Final Settlement for Resignation ID: {$resignation->id}",
            null,
            $validated
        );

        return redirect()->route('resignations.show', $resignation)
            ->with('success', 'ຕົກລົງສິ້ນສຸດບັນທຶກສຳເລັດ');
    }

    /**
     * Show final settlement
     */
    public function show(FinalSettlement $finalSettlement)
    {
        $finalSettlement->load('resignation');
        return view('final-settlements.show', compact('finalSettlement'));
    }

    /**
     * Edit final settlement
     */
    public function edit(FinalSettlement $finalSettlement)
    {
        if ($finalSettlement->payment_status !== 'pending') {
            return redirect()->route('resignations.show', $finalSettlement->resignation)
                ->with('warning', 'ບໍ່ສາມາດແກ້ໄຂຖ້າຊຳລະແລ້ວ');
        }

        return view('final-settlements.edit', compact('finalSettlement'));
    }

    /**
     * Update final settlement
     */
    public function update(Request $request, FinalSettlement $finalSettlement)
    {
        if ($finalSettlement->payment_status !== 'pending') {
            return redirect()->route('resignations.show', $finalSettlement->resignation)
                ->with('warning', 'ບໍ່ສາມາດແກ້ໄຂຖ້າຊຳລະແລ້ວ');
        }

        $validated = $request->validate([
            'settlement_date' => 'required|date',
            'basic_salary' => 'required|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'outstanding_leave_payout' => 'nullable|numeric|min:0',
            'gratuity' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Recalculate total
        $totalPayout = ($validated['basic_salary'] ?? 0) +
                      ($validated['allowances'] ?? 0) +
                      ($validated['outstanding_leave_payout'] ?? 0) +
                      ($validated['gratuity'] ?? 0) -
                      ($validated['deductions'] ?? 0);

        $validated['total_payout'] = max(0, $totalPayout);

        $oldValues = $finalSettlement->only(['settlement_date', 'basic_salary', 'allowances', 'outstanding_leave_payout', 'gratuity', 'deductions']);
        $finalSettlement->update($validated);

        \App\Models\AuditLog::logAction(
            'update',
            'FinalSettlement',
            $finalSettlement->id,
            null,
            $oldValues,
            $validated
        );

        return redirect()->route('resignations.show', $finalSettlement->resignation)
            ->with('success', 'ແກ້ໄຂຕົກລົງສິ້ນສຸດສຳເລັດ');
    }

    /**
     * Mark settlement as paid
     */
    public function markAsPaid(FinalSettlement $finalSettlement)
    {
        if ($finalSettlement->payment_status !== 'pending') {
            return redirect()->route('resignations.show', $finalSettlement->resignation)
                ->with('warning', 'ຊຳລະແລ້ວ');
        }

        $finalSettlement->markAsPaid();

        \App\Models\AuditLog::logAction(
            'update',
            'FinalSettlement',
            $finalSettlement->id,
            'Settlement marked as paid'
        );

        return redirect()->route('resignations.show', $finalSettlement->resignation)
            ->with('success', 'ຕົກລົງສິ້ນສຸດສະຖາບັນຊຳລະສຳເລັດ');
    }

    /**
     * Delete final settlement
     */
    public function destroy(FinalSettlement $finalSettlement)
    {
        if ($finalSettlement->payment_status !== 'pending') {
            return redirect()->route('resignations.show', $finalSettlement->resignation)
                ->with('warning', 'ບໍ່ສາມາດລຶບຖ້າຊຳລະແລ້ວ');
        }

        $resignation = $finalSettlement->resignation;

        \App\Models\AuditLog::logAction(
            'delete',
            'FinalSettlement',
            $finalSettlement->id,
            "Final Settlement for Resignation ID: {$resignation->id}"
        );

        $finalSettlement->delete();

        return redirect()->route('resignations.show', $resignation)
            ->with('success', 'ຕົກລົງສິ້ນສຸດຖືກລຶບແລ້ວ');
    }
}
