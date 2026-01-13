@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-2">{{ t('Purchase Order Details') }}</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ t('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('procurement.purchase-orders.index') }}">{{ t('Purchase Orders') }}</a></li>
                    <li class="breadcrumb-item active">{{ $purchaseOrder->po_number }}</li>
                </ol>
            </nav>
        </div>

        <div class="d-flex gap-2">
            @can('update', $purchaseOrder)
                @if($purchaseOrder->status === 'draft')
                    <form action="{{ route('procurement.purchase-orders.send', $purchaseOrder) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary" onclick="return confirm('{{ t('Send this purchase order to vendor?') }}')">
                            <i class="bi bi-send me-1"></i>{{ t('Send to Vendor') }}
                        </button>
                    </form>
                @endif

                @if($purchaseOrder->status === 'sent')
                    <form action="{{ route('procurement.purchase-orders.confirm', $purchaseOrder) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success" onclick="return confirm('{{ t('Confirm this purchase order?') }}')">
                            <i class="bi bi-check-circle me-1"></i>{{ t('Confirm Order') }}
                        </button>
                    </form>
                @endif

                @if(in_array($purchaseOrder->status, ['confirmed', 'partial']))
                    @can('receive', $purchaseOrder)
                        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#receiveItemsModal">
                            <i class="bi bi-box-arrow-in-down me-1"></i>{{ t('Receive Items') }}
                        </button>
                    @endcan
                @endif

                @if($purchaseOrder->status === 'received' && $purchaseOrder->payment_status === 'paid')
                    <form action="{{ route('procurement.purchase-orders.complete', $purchaseOrder) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success" onclick="return confirm('{{ t('Complete this purchase order?') }}')">
                            <i class="bi bi-check-circle-fill me-1"></i>{{ t('Complete Order') }}
                        </button>
                    </form>
                @endif

                @if($purchaseOrder->canBeCancelled())
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelModal">
                        <i class="bi bi-x-circle me-1"></i>{{ t('Cancel') }}
                    </button>
                @endif

                @if($purchaseOrder->canBeEdited())
                    <a href="{{ route('procurement.purchase-orders.edit', $purchaseOrder) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-1"></i>{{ t('Edit') }}
                    </a>
                @endif
            @endcan

            <a href="{{ route('procurement.purchase-orders.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>{{ t('Back to List') }}
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-primary">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-cash-stack text-primary" style="font-size: 2rem;"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="text-muted small">{{ t('Total Amount') }}</div>
                            <h4 class="mb-0">{{ number_format($purchaseOrder->total_amount, 2) }} ₭</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-success">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-wallet2 text-success" style="font-size: 2rem;"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="text-muted small">{{ t('Amount Paid') }}</div>
                            <h4 class="mb-0">{{ number_format($purchaseOrder->amount_paid, 2) }} ₭</h4>
                            @php
                                $paymentPercentage = $purchaseOrder->total_amount > 0
                                    ? ($purchaseOrder->amount_paid / $purchaseOrder->total_amount * 100)
                                    : 0;
                            @endphp
                            <small class="text-muted">({{ number_format($paymentPercentage, 1) }}%)</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-info">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-box-seam text-info" style="font-size: 2rem;"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="text-muted small">{{ t('Items Ordered') }}</div>
                            <h4 class="mb-0">{{ $purchaseOrder->items->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-warning">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-box-arrow-in-down text-warning" style="font-size: 2rem;"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="text-muted small">{{ t('Items Received') }}</div>
                            @php
                                $totalOrdered = $purchaseOrder->items->sum('quantity_ordered');
                                $totalReceived = $purchaseOrder->items->sum('quantity_received');
                                $receivePercentage = $totalOrdered > 0 ? ($totalReceived / $totalOrdered * 100) : 0;
                            @endphp
                            <h4 class="mb-0">{{ number_format($totalReceived, 2) }}/{{ number_format($totalOrdered, 2) }}</h4>
                            <small class="text-muted">({{ number_format($receivePercentage, 1) }}%)</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- PO Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">{{ t('Purchase Order Information') }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">{{ t('PO Number') }}</label>
                            <div class="font-monospace fw-bold">{{ $purchaseOrder->po_number }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">{{ t('Status') }}</label>
                            <div>
                                @php
                                    $statusColors = [
                                        'draft' => 'secondary',
                                        'sent' => 'primary',
                                        'confirmed' => 'info',
                                        'partial' => 'warning',
                                        'received' => 'success',
                                        'completed' => 'success',
                                        'cancelled' => 'danger'
                                    ];
                                    $statusColor = $statusColors[$purchaseOrder->status] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $statusColor }}">{{ t(ucfirst($purchaseOrder->status)) }}</span>
                                <span class="badge bg-{{ $purchaseOrder->payment_status === 'paid' ? 'success' : ($purchaseOrder->payment_status === 'partially_paid' ? 'warning' : 'danger') }} ms-2">
                                    {{ t(ucfirst(str_replace('_', ' ', $purchaseOrder->payment_status))) }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">{{ t('Vendor') }}</label>
                            <div>
                                <a href="{{ route('procurement.vendors.show', $purchaseOrder->vendor) }}" class="text-decoration-none">
                                    {{ $purchaseOrder->vendor->name }}
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">{{ t('Purchase Requisition') }}</label>
                            <div>
                                @if($purchaseOrder->purchaseRequisition)
                                    <a href="{{ route('procurement.requisitions.show', $purchaseOrder->purchaseRequisition) }}" class="text-decoration-none font-monospace">
                                        {{ $purchaseOrder->purchaseRequisition->pr_number }}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">{{ t('Order Date') }}</label>
                            <div>{{ $purchaseOrder->order_date ? \Carbon\Carbon::parse($purchaseOrder->order_date)->format('d/m/Y') : '-' }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">{{ t('Expected Delivery Date') }}</label>
                            <div>{{ $purchaseOrder->expected_delivery_date ? \Carbon\Carbon::parse($purchaseOrder->expected_delivery_date)->format('d/m/Y') : '-' }}</div>
                        </div>
                        @if($purchaseOrder->notes)
                            <div class="col-12 mb-3">
                                <label class="text-muted small">{{ t('Notes') }}</label>
                                <div class="text-muted">{{ $purchaseOrder->notes }}</div>
                            </div>
                        @endif
                        <div class="col-md-6">
                            <label class="text-muted small">{{ t('Created By') }}</label>
                            <div>{{ $purchaseOrder->creator->name ?? '-' }}</div>
                            <small class="text-muted">{{ $purchaseOrder->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items Table -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">{{ t('Order Items') }}</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ t('Item Name') }}</th>
                                    <th class="text-end">{{ t('Qty Ordered') }}</th>
                                    <th class="text-end">{{ t('Qty Received') }}</th>
                                    <th>{{ t('Unit') }}</th>
                                    <th class="text-end">{{ t('Unit Price') }}</th>
                                    <th class="text-end">{{ t('Total') }}</th>
                                    <th class="text-center">{{ t('Status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($purchaseOrder->items as $item)
                                    <tr>
                                        <td>
                                            <div class="fw-medium">{{ $item->item_name }}</div>
                                            @if($item->description)
                                                <small class="text-muted">{{ $item->description }}</small>
                                            @endif
                                        </td>
                                        <td class="text-end">{{ number_format($item->quantity_ordered, 2) }}</td>
                                        <td class="text-end">
                                            <span class="{{ $item->quantity_received >= $item->quantity_ordered ? 'text-success fw-bold' : 'text-muted' }}">
                                                {{ number_format($item->quantity_received, 2) }}
                                            </span>
                                        </td>
                                        <td>{{ $item->unit }}</td>
                                        <td class="text-end">{{ number_format($item->unit_price, 2) }}</td>
                                        <td class="text-end fw-medium">{{ number_format($item->line_total, 2) }} ₭</td>
                                        <td class="text-center">
                                            @php
                                                $itemStatusColors = [
                                                    'pending' => 'secondary',
                                                    'partial' => 'warning',
                                                    'received' => 'success'
                                                ];
                                                $itemStatusColor = $itemStatusColors[$item->status] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $itemStatusColor }}">{{ t(ucfirst($item->status)) }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            {{ t('No items found') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Payment Summary -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">{{ t('Payment Summary') }}</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">{{ t('Subtotal') }}:</span>
                        <span class="fw-medium">{{ number_format($purchaseOrder->subtotal, 2) }} ₭</span>
                    </div>
                    @if($purchaseOrder->tax_amount > 0)
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">{{ t('Tax') }}:</span>
                            <span>{{ number_format($purchaseOrder->tax_amount, 2) }} ₭</span>
                        </div>
                    @endif
                    @if($purchaseOrder->discount_amount > 0)
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>{{ t('Discount') }}:</span>
                            <span>-{{ number_format($purchaseOrder->discount_amount, 2) }} ₭</span>
                        </div>
                    @endif
                    @if($purchaseOrder->shipping_cost > 0)
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">{{ t('Shipping') }}:</span>
                            <span>{{ number_format($purchaseOrder->shipping_cost, 2) }} ₭</span>
                        </div>
                    @endif
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="fw-bold">{{ t('Total Amount') }}:</span>
                        <span class="fw-bold fs-5 text-primary">{{ number_format($purchaseOrder->total_amount, 2) }} ₭</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>{{ t('Amount Paid') }}:</span>
                        <span class="fw-medium">{{ number_format($purchaseOrder->amount_paid, 2) }} ₭</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-danger">{{ t('Balance Due') }}:</span>
                        <span class="fw-medium text-danger">{{ number_format($purchaseOrder->total_amount - $purchaseOrder->amount_paid, 2) }} ₭</span>
                    </div>

                    @if($purchaseOrder->payment_terms)
                        <hr>
                        <div>
                            <label class="text-muted small">{{ t('Payment Terms') }}</label>
                            <div class="small">{{ $purchaseOrder->payment_terms }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Delivery Information -->
            @if($purchaseOrder->delivery_address || $purchaseOrder->delivery_contact)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">{{ t('Delivery Information') }}</h5>
                    </div>
                    <div class="card-body">
                        @if($purchaseOrder->delivery_address)
                            <div class="mb-3">
                                <label class="text-muted small">{{ t('Delivery Address') }}</label>
                                <div>{{ $purchaseOrder->delivery_address }}</div>
                            </div>
                        @endif
                        @if($purchaseOrder->delivery_contact)
                            <div>
                                <label class="text-muted small">{{ t('Contact Person') }}</label>
                                <div>{{ $purchaseOrder->delivery_contact }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Cancellation Information -->
            @if($purchaseOrder->status === 'cancelled' && ($purchaseOrder->cancelled_by || $purchaseOrder->cancellation_reason))
                <div class="card border-danger mb-4">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">{{ t('Cancellation Information') }}</h5>
                    </div>
                    <div class="card-body">
                        @if($purchaseOrder->cancelled_by)
                            <div class="mb-2">
                                <label class="text-muted small">{{ t('Cancelled By') }}</label>
                                <div>{{ $purchaseOrder->canceller->name ?? '-' }}</div>
                                @if($purchaseOrder->cancelled_at)
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($purchaseOrder->cancelled_at)->format('d/m/Y H:i') }}</small>
                                @endif
                            </div>
                        @endif
                        @if($purchaseOrder->cancellation_reason)
                            <div>
                                <label class="text-muted small">{{ t('Reason') }}</label>
                                <div class="text-muted">{{ $purchaseOrder->cancellation_reason }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Receive Items Modal -->
@can('receive', $purchaseOrder)
    @if(in_array($purchaseOrder->status, ['confirmed', 'partial']))
        <div class="modal fade" id="receiveItemsModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form action="{{ route('procurement.purchase-orders.receive', $purchaseOrder) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">{{ t('Receive Items') }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>{{ t('Item Name') }}</th>
                                            <th class="text-end">{{ t('Ordered') }}</th>
                                            <th class="text-end">{{ t('Already Received') }}</th>
                                            <th class="text-end">{{ t('Remaining') }}</th>
                                            <th class="text-end" style="width: 120px;">{{ t('Receive Now') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($purchaseOrder->items as $item)
                                            @php
                                                $remaining = $item->quantity_ordered - $item->quantity_received;
                                            @endphp
                                            <tr>
                                                <td>{{ $item->item_name }}</td>
                                                <td class="text-end">{{ number_format($item->quantity_ordered, 2) }}</td>
                                                <td class="text-end">{{ number_format($item->quantity_received, 2) }}</td>
                                                <td class="text-end {{ $remaining > 0 ? 'text-warning fw-bold' : 'text-success' }}">
                                                    {{ number_format($remaining, 2) }}
                                                </td>
                                                <td>
                                                    @if($remaining > 0)
                                                        <input type="number"
                                                               name="items[{{ $item->id }}]"
                                                               class="form-control form-control-sm text-end"
                                                               min="0"
                                                               max="{{ $remaining }}"
                                                               step="0.01"
                                                               value="{{ $remaining }}">
                                                    @else
                                                        <span class="badge bg-success">{{ t('Complete') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3">
                                <label class="form-label">{{ t('Receiving Notes') }}</label>
                                <textarea name="receiving_notes" class="form-control" rows="3" placeholder="{{ t('Optional notes about this delivery') }}"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ t('Cancel') }}</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-box-arrow-in-down me-1"></i>{{ t('Receive Items') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endcan

<!-- Cancel Modal -->
@can('update', $purchaseOrder)
    @if($purchaseOrder->canBeCancelled())
        <div class="modal fade" id="cancelModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('procurement.purchase-orders.cancel', $purchaseOrder) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">{{ t('Cancel Purchase Order') }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                {{ t('Are you sure you want to cancel this purchase order?') }}
                            </div>

                            <div class="mb-3">
                                <label for="cancellation_reason" class="form-label">{{ t('Cancellation Reason') }} <span class="text-danger">*</span></label>
                                <textarea name="cancellation_reason" id="cancellation_reason" class="form-control" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ t('Close') }}</button>
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-x-circle me-1"></i>{{ t('Cancel Order') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endcan
@endsection
