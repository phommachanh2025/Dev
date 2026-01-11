<?php

namespace App\Http\Controllers;

use App\Models\Resignation;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Department;
use Illuminate\Support\Facades\Auth;

class ResignationController extends Controller
{
    /**
     * Display a listing of resignations
     */
    public function index(Request $request)
    {
        $departments = Department::all();
        $query = Resignation::with(['employee.department', 'approver'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department')) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('department_id', $request->department);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $resignations = $query->paginate(15);

        return view('resignations.index', compact('resignations', 'departments'));
    }

    /**
     * Show the form for creating a new resignation
     */
    public function create()
    {
        $employees = Employee::with('user')->get();
        return view('resignations.create', compact('employees'));
    }

    /**
     * Store a newly created resignation in database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'notice_date' => 'required|date|after_or_equal:today',
            'last_working_day' => 'required|date|after:notice_date',
            'reason' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
        ]);

        $resignation = Resignation::create($validated);

        // Log the action
        \App\Models\AuditLog::logAction(
            'create',
            'Resignation',
            $resignation->id,
            "Resignation for Employee ID: {$resignation->employee_id}",
            null,
            $validated
        );

        return redirect()->route('resignations.show', $resignation)
            ->with('success', 'ລາຍລະອຽດອອກໄດ້ບັນທຶກສຳເລັດ');
    }

    /**
     * Display the specified resignation
     */
    public function show(Resignation $resignation)
    {
        $resignation->load(['employee', 'exitInterview', 'finalSettlement', 'approver']);
        return view('resignations.show', compact('resignation'));
    }

    /**
     * Show the form for editing the specified resignation
     */
    public function edit(Resignation $resignation)
    {
        if ($resignation->status !== 'pending') {
            return redirect()->route('resignations.show', $resignation)
                ->with('warning', 'ບໍ່ສາມາດແກ້ໄຂໄດ້ - ລະບົບໄດ້ອະນຸມັດແລ້ວ');
        }

        $employees = Employee::with('user')->get();
        return view('resignations.edit', compact('resignation', 'employees'));
    }

    /**
     * Update the specified resignation in database
     */
    public function update(Request $request, Resignation $resignation)
    {
        if ($resignation->status !== 'pending') {
            return redirect()->route('resignations.show', $resignation)
                ->with('error', 'ບໍ່ສາມາດແກ້ໄຂລະບົບທີ່ອະນຸມັດແລ້ວ');
        }

        $validated = $request->validate([
            'notice_date' => 'required|date',
            'last_working_day' => 'required|date|after:notice_date',
            'reason' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
        ]);

        $oldValues = $resignation->only(['notice_date', 'last_working_day', 'reason', 'notes']);
        $resignation->update($validated);

        // Log the action
        \App\Models\AuditLog::logAction(
            'update',
            'Resignation',
            $resignation->id,
            null,
            $oldValues,
            $validated
        );

        return redirect()->route('resignations.show', $resignation)
            ->with('success', 'ແກ້ໄຂລາຍລະອຽດອອກສຳເລັດ');
    }

    /**
     * Remove the specified resignation from database
     */
    public function destroy(Resignation $resignation)
    {
        if ($resignation->status !== 'pending') {
            return redirect()->route('resignations.index')
                ->with('error', 'ບໍ່ສາມາດລຶບລະບົບທີ່ອະນຸມັດແລ້ວ');
        }

        \App\Models\AuditLog::logAction(
            'delete',
            'Resignation',
            $resignation->id,
            "Resignation for Employee ID: {$resignation->employee_id}"
        );

        $resignation->delete();

        return redirect()->route('resignations.index')
            ->with('success', 'ລາຍລະອຽດອອກຖືກລຶບແລ້ວ');
    }

    /**
     * Approve a resignation
     */
    public function approve(Resignation $resignation)
    {
        $this->authorize('approve', $resignation);

        if ($resignation->status !== 'pending') {
            return redirect()->route('resignations.show', $resignation)
                ->with('warning', 'ລະບົບອະນຸມັດແລ້ວ');
        }

        $resignation->approve(Auth::user());

        \App\Models\AuditLog::logAction(
            'approve',
            'Resignation',
            $resignation->id,
            "Resignation approved by {$resignation->approver->name}"
        );

        return redirect()->route('resignations.show', $resignation)
            ->with('success', 'ລາຍລະອຽດອອກອະນຸມັດສຳເລັດ');
    }

    /**
     * Reject a resignation
     */
    public function reject(Request $request, Resignation $resignation)
    {
        $this->authorize('reject', $resignation);

        if ($resignation->status !== 'pending') {
            return redirect()->route('resignations.show', $resignation)
                ->with('warning', 'ລະບົບອະນຸມັດແລ້ວ');
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $resignation->reject();
        $resignation->update(['notes' => 'Rejected: ' . $validated['rejection_reason']]);

        \App\Models\AuditLog::logAction(
            'reject',
            'Resignation',
            $resignation->id,
            "Resignation rejected: {$validated['rejection_reason']}"
        );

        return redirect()->route('resignations.show', $resignation)
            ->with('success', 'ປະຕິເສດລາຍລະອຽດອອກສຳເລັດ');
    }

    /**
     * Mark resignation as completed
     */
    public function complete(Resignation $resignation)
    {
        $this->authorize('update', $resignation);

        if ($resignation->status !== 'approved') {
            return redirect()->route('resignations.show', $resignation)
                ->with('warning', 'ອະນຸມັດຕ້ອງກ່ອນອື່ນ');
        }

        if (now()->date() < $resignation->last_working_day) {
            return redirect()->route('resignations.show', $resignation)
                ->with('warning', 'ບໍ່ສາມາດເຮັດໃຫ້ສຳເລັດຕໍ່ກວນຸ້ບປາກຜະເກົາ');
        }

        $resignation->markAsCompleted();

        \App\Models\AuditLog::logAction(
            'complete',
            'Resignation',
            $resignation->id,
            "Resignation marked as completed"
        );

        return redirect()->route('resignations.show', $resignation)
            ->with('success', 'ສະຖາບັນອອກສຳເລັດແລ້ວ');
    }

    /**
     * Export resignation data
     */
    public function export()
    {
        $resignations = Resignation::with(['employee', 'approver'])->get();

        return response()->json($resignations);
    }
}
