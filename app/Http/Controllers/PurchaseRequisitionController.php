<?php

namespace App\Http\Controllers;

use App\Models\PurchaseRequisition;
use App\Models\PurchaseRequisitionItem;
use App\Models\Department;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseRequisitionController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', PurchaseRequisition::class);

        $query = PurchaseRequisition::with(['requester', 'department', 'items']);

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('requisition_type')) {
            $query->where('requisition_type', $request->requisition_type);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('pr_number', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Show only user's own PRs if not admin/manager
        if (!auth()->user()->hasRole(['admin', 'procurement_manager'])) {
            $query->byRequester(auth()->id());
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');
        $query->orderBy($sortBy, $sortDir);

        $requisitions = $query->paginate(20);

        // Get filter options
        $statuses = ['draft', 'pending', 'approved', 'rejected', 'cancelled', 'completed'];
        $priorities = ['low', 'normal', 'high', 'urgent'];
        $requisitionTypes = ['goods', 'services', 'both'];
        $departments = Department::orderBy('name')->get();

        return view('procurement.requisitions.index', compact(
            'requisitions',
            'statuses',
            'priorities',
            'requisitionTypes',
            'departments'
        ));
    }

    public function create()
    {
        $this->authorize('create', PurchaseRequisition::class);

        $departments = Department::orderBy('name')->get();
        $vendors = Vendor::active()->orderBy('name')->get();
        $priorities = ['low', 'normal', 'high', 'urgent'];
        $requisitionTypes = ['goods', 'services', 'both'];

        return view('procurement.requisitions.create', compact(
            'departments',
            'vendors',
            'priorities',
            'requisitionTypes'
        ));
    }

    public function store(Request $request)
    {
        $this->authorize('create', PurchaseRequisition::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'required_date' => 'nullable|date',
            'priority' => 'required|in:low,normal,high,urgent',
            'requisition_type' => 'required|in:goods,services,both',
            'budget_code' => 'nullable|string|max:255',
            'justification' => 'nullable|string',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_name' => 'required|string|max:255',
            'items.*.description' => 'nullable|string',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_of_measure' => 'required|string|max:50',
            'items.*.estimated_unit_price' => 'required|numeric|min:0',
            'items.*.preferred_vendor_id' => 'nullable|exists:vendors,id',
            'items.*.specifications' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Create PR
            $pr = PurchaseRequisition::create([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'requested_by' => auth()->id(),
                'department_id' => $validated['department_id'] ?? auth()->user()->department_id,
                'required_date' => $validated['required_date'] ?? null,
                'priority' => $validated['priority'],
                'requisition_type' => $validated['requisition_type'],
                'budget_code' => $validated['budget_code'] ?? null,
                'justification' => $validated['justification'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'status' => 'draft',
            ]);

            // Create items
            foreach ($validated['items'] as $itemData) {
                $pr->items()->create([
                    'item_name' => $itemData['item_name'],
                    'description' => $itemData['description'] ?? null,
                    'quantity' => $itemData['quantity'],
                    'unit_of_measure' => $itemData['unit_of_measure'],
                    'estimated_unit_price' => $itemData['estimated_unit_price'],
                    'preferred_vendor_id' => $itemData['preferred_vendor_id'] ?? null,
                    'specifications' => $itemData['specifications'] ?? null,
                ]);
            }

            // Calculate total
            $pr->calculateTotal();

            DB::commit();

            return redirect()->route('procurement.requisitions.show', $pr)
                ->with('success', t('Purchase requisition created successfully'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', t('Failed to create purchase requisition'));
        }
    }

    public function show(PurchaseRequisition $requisition)
    {
        $this->authorize('view', $requisition);

        $requisition->load(['requester', 'department', 'approver', 'rejector', 'items.preferredVendor']);

        return view('procurement.requisitions.show', compact('requisition'));
    }

    public function edit(PurchaseRequisition $requisition)
    {
        $this->authorize('update', $requisition);

        if (!$requisition->canBeEdited()) {
            return back()->with('error', t('This requisition cannot be edited'));
        }

        $departments = Department::orderBy('name')->get();
        $vendors = Vendor::active()->orderBy('name')->get();
        $priorities = ['low', 'normal', 'high', 'urgent'];
        $requisitionTypes = ['goods', 'services', 'both'];

        return view('procurement.requisitions.edit', compact(
            'requisition',
            'departments',
            'vendors',
            'priorities',
            'requisitionTypes'
        ));
    }

    public function update(Request $request, PurchaseRequisition $requisition)
    {
        $this->authorize('update', $requisition);

        if (!$requisition->canBeEdited()) {
            return back()->with('error', t('This requisition cannot be edited'));
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'required_date' => 'nullable|date',
            'priority' => 'required|in:low,normal,high,urgent',
            'requisition_type' => 'required|in:goods,services,both',
            'budget_code' => 'nullable|string|max:255',
            'justification' => 'nullable|string',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_name' => 'required|string|max:255',
            'items.*.description' => 'nullable|string',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_of_measure' => 'required|string|max:50',
            'items.*.estimated_unit_price' => 'required|numeric|min:0',
            'items.*.preferred_vendor_id' => 'nullable|exists:vendors,id',
            'items.*.specifications' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Update PR
            $requisition->update([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'department_id' => $validated['department_id'] ?? $requisition->department_id,
                'required_date' => $validated['required_date'] ?? null,
                'priority' => $validated['priority'],
                'requisition_type' => $validated['requisition_type'],
                'budget_code' => $validated['budget_code'] ?? null,
                'justification' => $validated['justification'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            // Delete existing items and recreate
            $requisition->items()->delete();

            foreach ($validated['items'] as $itemData) {
                $requisition->items()->create([
                    'item_name' => $itemData['item_name'],
                    'description' => $itemData['description'] ?? null,
                    'quantity' => $itemData['quantity'],
                    'unit_of_measure' => $itemData['unit_of_measure'],
                    'estimated_unit_price' => $itemData['estimated_unit_price'],
                    'preferred_vendor_id' => $itemData['preferred_vendor_id'] ?? null,
                    'specifications' => $itemData['specifications'] ?? null,
                ]);
            }

            // Recalculate total
            $requisition->calculateTotal();

            DB::commit();

            return redirect()->route('procurement.requisitions.show', $requisition)
                ->with('success', t('Purchase requisition updated successfully'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', t('Failed to update purchase requisition'));
        }
    }

    public function destroy(PurchaseRequisition $requisition)
    {
        $this->authorize('delete', $requisition);

        if (!$requisition->canBeEdited()) {
            return back()->with('error', t('This requisition cannot be deleted'));
        }

        $requisition->delete();

        return redirect()->route('procurement.requisitions.index')
            ->with('success', t('Purchase requisition deleted successfully'));
    }

    // Workflow actions
    public function submit(PurchaseRequisition $requisition)
    {
        $this->authorize('update', $requisition);

        if (!$requisition->canBeSubmitted()) {
            return back()->with('error', t('This requisition cannot be submitted'));
        }

        $requisition->submit();

        return back()->with('success', t('Purchase requisition submitted for approval'));
    }

    public function approve(Request $request, PurchaseRequisition $requisition)
    {
        $this->authorize('approve', $requisition);

        if (!$requisition->canBeApproved()) {
            return back()->with('error', t('This requisition cannot be approved'));
        }

        $validated = $request->validate([
            'approval_notes' => 'nullable|string',
        ]);

        $requisition->approve(auth()->user(), $validated['approval_notes'] ?? null);

        return back()->with('success', t('Purchase requisition approved successfully'));
    }

    public function reject(Request $request, PurchaseRequisition $requisition)
    {
        $this->authorize('approve', $requisition);

        if (!$requisition->canBeRejected()) {
            return back()->with('error', t('This requisition cannot be rejected'));
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string',
        ]);

        $requisition->reject(auth()->user(), $validated['rejection_reason']);

        return back()->with('success', t('Purchase requisition rejected'));
    }

    public function cancel(PurchaseRequisition $requisition)
    {
        $this->authorize('update', $requisition);

        if (!$requisition->canBeCancelled()) {
            return back()->with('error', t('This requisition cannot be cancelled'));
        }

        $requisition->cancel();

        return back()->with('success', t('Purchase requisition cancelled'));
    }
}
