<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseRequisition;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', PurchaseOrder::class);

        $query = PurchaseOrder::with(['vendor', 'purchaseRequisition', 'items']);

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('vendor_id')) {
            $query->where('vendor_id', $request->vendor_id);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('po_number', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('vendor_reference', 'like', "%{$search}%");
            });
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');
        $query->orderBy($sortBy, $sortDir);

        $purchaseOrders = $query->paginate(20);

        $statuses = ['draft', 'sent', 'confirmed', 'partial', 'received', 'completed', 'cancelled'];
        $paymentStatuses = ['unpaid', 'partially_paid', 'paid'];
        $vendors = Vendor::active()->orderBy('name')->get();

        return view('procurement.purchase-orders.index', compact(
            'purchaseOrders',
            'statuses',
            'paymentStatuses',
            'vendors'
        ));
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $this->authorize('view', $purchaseOrder);

        $purchaseOrder->load(['vendor', 'purchaseRequisition', 'items', 'creator', 'approver']);

        return view('procurement.purchase-orders.show', compact('purchaseOrder'));
    }

    public function send(PurchaseOrder $purchaseOrder)
    {
        $this->authorize('update', $purchaseOrder);

        if (!$purchaseOrder->canBeSent()) {
            return back()->with('error', t('This purchase order cannot be sent'));
        }

        $purchaseOrder->send();

        return back()->with('success', t('Purchase order sent to vendor'));
    }

    public function confirm(PurchaseOrder $purchaseOrder)
    {
        $this->authorize('update', $purchaseOrder);

        if (!$purchaseOrder->canBeConfirmed()) {
            return back()->with('error', t('This purchase order cannot be confirmed'));
        }

        $purchaseOrder->confirm();

        return back()->with('success', t('Purchase order confirmed'));
    }

    public function receive(Request $request, PurchaseOrder $purchaseOrder)
    {
        $this->authorize('receive', $purchaseOrder);

        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:purchase_order_items,id',
            'items.*.quantity_received' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            foreach ($validated['items'] as $itemData) {
                $item = $purchaseOrder->items()->findOrFail($itemData['id']);
                $item->receiveQuantity($itemData['quantity_received']);
            }

            DB::commit();
            return back()->with('success', t('Items received successfully'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', t('Failed to receive items'));
        }
    }

    public function complete(PurchaseOrder $purchaseOrder)
    {
        $this->authorize('update', $purchaseOrder);

        if (!$purchaseOrder->complete()) {
            return back()->with('error', t('This purchase order cannot be completed'));
        }

        return back()->with('success', t('Purchase order completed'));
    }

    public function cancel(PurchaseOrder $purchaseOrder)
    {
        $this->authorize('delete', $purchaseOrder);

        if (!$purchaseOrder->canBeCancelled()) {
            return back()->with('error', t('This purchase order cannot be cancelled'));
        }

        $purchaseOrder->cancel();

        return back()->with('success', t('Purchase order cancelled'));
    }
}
