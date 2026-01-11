<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectExpense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectExpenseController extends Controller
{
    /**
     * Display expenses for a project
     */
    public function index(Project $project)
    {
        $expenses = $project->expenses()
            ->with('employee')
            ->latest()
            ->paginate(20);

        $stats = [
            'total_expenses' => $project->expenses()->sum('amount'),
            'approved_expenses' => $project->expenses()->approved()->sum('amount'),
            'pending_expenses' => $project->expenses()->where('approval_status', 'pending')->sum('amount'),
            'budget_remaining' => $project->budget - $project->expenses()->approved()->sum('amount'),
        ];

        return view('projects.expenses.index', compact('project', 'expenses', 'stats'));
    }

    /**
     * Store a new expense
     */
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'expense_category' => 'required|in:materials,labor,equipment,travel,utilities,software,consulting,other',
            'description' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'currency' => 'nullable|string|max:3',
            'expense_date' => 'required|date',
            'vendor_name' => 'nullable|string|max:255',
            'invoice_number' => 'nullable|string|max:255',
            'receipt_url' => 'nullable|url',
            'is_billable' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        $validated['project_id'] = $project->id;
        $validated['employee_id'] = auth()->user()->employee->id ?? null;
        $validated['is_billable'] = $request->has('is_billable');
        $validated['approval_status'] = 'pending';
        $validated['currency'] = $validated['currency'] ?? 'LAK';

        ProjectExpense::create($validated);

        return back()->with('success', 'ບັນທຶກຄ່າໃຊ້ຈ່າຍສຳເລັດ!');
    }

    /**
     * Update expense
     */
    public function update(Request $request, Project $project, ProjectExpense $expense)
    {
        $validated = $request->validate([
            'expense_category' => 'sometimes|required|in:materials,labor,equipment,travel,utilities,software,consulting,other',
            'description' => 'sometimes|required|string',
            'amount' => 'sometimes|required|numeric|min:0',
            'currency' => 'nullable|string|max:3',
            'expense_date' => 'sometimes|required|date',
            'vendor_name' => 'nullable|string|max:255',
            'invoice_number' => 'nullable|string|max:255',
            'receipt_url' => 'nullable|url',
            'is_billable' => 'boolean',
            'notes' => 'nullable|string',
        ]);

        if ($request->has('is_billable')) {
            $validated['is_billable'] = true;
        }

        $expense->update($validated);

        return back()->with('success', 'ອັບເດດຄ່າໃຊ້ຈ່າຍສຳເລັດ!');
    }

    /**
     * Delete expense
     */
    public function destroy(Project $project, ProjectExpense $expense)
    {
        $expense->delete();
        return back()->with('success', 'ລຶບຄ່າໃຊ້ຈ່າຍສຳເລັດ!');
    }

    /**
     * Approve expense
     */
    public function approve(Project $project, ProjectExpense $expense)
    {
        $expense->approve();
        return back()->with('success', 'ອະນຸມັດຄ່າໃຊ້ຈ່າຍສຳເລັດ!');
    }

    /**
     * Reject expense
     */
    public function reject(Request $request, Project $project, ProjectExpense $expense)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string',
        ]);

        $expense->reject($validated['rejection_reason']);

        return back()->with('success', 'ປະຕິເສດຄ່າໃຊ້ຈ່າຍສຳເລັດ!');
    }
}
