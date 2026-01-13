<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use App\Models\PurchaseRequisition;
use App\Models\Vendor;
use Illuminate\Http\Request;

class QuotationController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Quotation::class);

        $query = Quotation::with(['purchaseRequisition', 'vendor', 'items']);

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('purchase_requisition_id')) {
            $query->where('purchase_requisition_id', $request->purchase_requisition_id);
        }

        if ($request->filled('vendor_id')) {
            $query->where('vendor_id', $request->vendor_id);
        }

        if ($request->filled('is_selected')) {
            $query->where('is_selected', $request->is_selected === '1');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('quotation_number', 'like', "%{$search}%")
                    ->orWhere('vendor_quotation_ref', 'like', "%{$search}%");
            });
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');
        $query->orderBy($sortBy, $sortDir);

        $quotations = $query->paginate(20);

        $statuses = ['draft', 'submitted', 'received', 'under_review', 'accepted', 'rejected', 'expired'];
        $vendors = Vendor::active()->orderBy('name')->get();
        $requisitions = PurchaseRequisition::approved()->orderBy('pr_number', 'desc')->get();

        return view('procurement.quotations.index', compact(
            'quotations',
            'statuses',
            'vendors',
            'requisitions'
        ));
    }

    public function show(Quotation $quotation)
    {
        $this->authorize('view', $quotation);

        $quotation->load(['purchaseRequisition', 'vendor', 'items.purchaseRequisitionItem', 'creator', 'selector']);

        return view('procurement.quotations.show', compact('quotation'));
    }

    public function compare(Request $request)
    {
        $this->authorize('viewAny', Quotation::class);

        $requisitionId = $request->get('purchase_requisition_id');

        if (!$requisitionId) {
            return redirect()->route('procurement.quotations.index')
                ->with('error', t('Please select a purchase requisition'));
        }

        $requisition = PurchaseRequisition::with('items')->findOrFail($requisitionId);

        $quotations = Quotation::with(['vendor', 'items'])
            ->forRequisition($requisitionId)
            ->whereIn('status', ['received', 'under_review', 'accepted'])
            ->orderBy('overall_score', 'desc')
            ->get();

        if ($quotations->isEmpty()) {
            return redirect()->route('procurement.quotations.index')
                ->with('error', t('No quotations found for this requisition'));
        }

        // Ensure all scores are calculated
        foreach ($quotations as $quotation) {
            $quotation->calculateScores();
        }

        return view('procurement.quotations.compare', compact('requisition', 'quotations'));
    }

    public function select(Request $request, Quotation $quotation)
    {
        $this->authorize('select', $quotation);

        $validated = $request->validate([
            'selection_reason' => 'nullable|string',
        ]);

        if ($quotation->select(auth()->user(), $validated['selection_reason'] ?? null)) {
            return back()->with('success', t('Quotation selected successfully'));
        }

        return back()->with('error', t('Failed to select quotation'));
    }

    public function reject(Quotation $quotation)
    {
        $this->authorize('update', $quotation);

        if ($quotation->reject()) {
            return back()->with('success', t('Quotation rejected'));
        }

        return back()->with('error', t('Failed to reject quotation'));
    }
}
