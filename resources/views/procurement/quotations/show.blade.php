@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-2">{{ t('Quotation Details') }}</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ t('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('procurement.quotations.index') }}">{{ t('Quotations') }}</a></li>
                    <li class="breadcrumb-item active">{{ $quotation->quotation_number }}</li>
                </ol>
            </nav>
        </div>

        <div class="d-flex gap-2">
            @can('select', $quotation)
                @if($quotation->status === 'under_review' && !$quotation->is_selected)
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#selectModal">
                        <i class="bi bi-star-fill me-1"></i>{{ t('Select This Quotation') }}
                    </button>
                @endif
            @endcan

            @can('update', $quotation)
                @if(in_array($quotation->status, ['draft', 'submitted', 'received']))
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                        <i class="bi bi-x-circle me-1"></i>{{ t('Reject') }}
                    </button>
                @endif

                @if($quotation->canBeEdited())
                    <a href="{{ route('procurement.quotations.edit', $quotation) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-1"></i>{{ t('Edit') }}
                    </a>
                @endif
            @endcan

            <!-- Compare Button -->
            @if($quotation->purchaseRequisition)
                <a href="{{ route('procurement.quotations.compare', ['purchase_requisition_id' => $quotation->purchase_requisition_id]) }}" class="btn btn-info">
                    <i class="bi bi-bar-chart me-1"></i>{{ t('Compare Quotations') }}
                </a>
            @endif

            <a href="{{ route('procurement.quotations.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>{{ t('Back to List') }}
            </a>
        </div>
    </div>

    <!-- Selection Alert -->
    @if($quotation->is_selected)
        <div class="alert alert-success border-success" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-star-fill fs-4 me-3"></i>
                <div class="flex-grow-1">
                    <h5 class="alert-heading mb-1">{{ t('Selected Quotation') }}</h5>
                    <p class="mb-0">
                        {{ t('This quotation was selected by') }} <strong>{{ $quotation->selector->name ?? '-' }}</strong>
                        {{ t('on') }} {{ $quotation->selected_at ? \Carbon\Carbon::parse($quotation->selected_at)->format('d/m/Y H:i') : '-' }}
                    </p>
                    @if($quotation->selection_reason)
                        <p class="mb-0 mt-2"><strong>{{ t('Reason') }}:</strong> {{ $quotation->selection_reason }}</p>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Quotation Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">{{ t('Quotation Information') }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">{{ t('Quotation Number') }}</label>
                            <div class="font-monospace fw-bold">{{ $quotation->quotation_number }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">{{ t('Status') }}</label>
                            <div>
                                @php
                                    $statusColors = [
                                        'draft' => 'secondary',
                                        'submitted' => 'primary',
                                        'received' => 'info',
                                        'under_review' => 'warning',
                                        'accepted' => 'success',
                                        'rejected' => 'danger',
                                        'expired' => 'dark'
                                    ];
                                    $statusColor = $statusColors[$quotation->status] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $statusColor }}">{{ t(ucfirst(str_replace('_', ' ', $quotation->status))) }}</span>
                                @if($quotation->is_selected)
                                    <span class="badge bg-success ms-2">
                                        <i class="bi bi-star-fill"></i> {{ t('Selected') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">{{ t('Vendor') }}</label>
                            <div>
                                <a href="{{ route('procurement.vendors.show', $quotation->vendor) }}" class="text-decoration-none">
                                    {{ $quotation->vendor->name }}
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">{{ t('Purchase Requisition') }}</label>
                            <div>
                                <a href="{{ route('procurement.requisitions.show', $quotation->purchaseRequisition) }}" class="text-decoration-none font-monospace">
                                    {{ $quotation->purchaseRequisition->pr_number }}
                                </a>
                            </div>
                        </div>
                        @if($quotation->vendor_quotation_ref)
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">{{ t('Vendor Reference') }}</label>
                                <div>{{ $quotation->vendor_quotation_ref }}</div>
                            </div>
                        @endif
                        @if($quotation->delivery_days)
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">{{ t('Delivery Time') }}</label>
                                <div>{{ $quotation->delivery_days }} {{ t('days') }}</div>
                            </div>
                        @endif
                        @if($quotation->valid_until)
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">{{ t('Valid Until') }}</label>
                                <div>{{ \Carbon\Carbon::parse($quotation->valid_until)->format('d/m/Y') }}</div>
                            </div>
                        @endif
                        @if($quotation->payment_terms)
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">{{ t('Payment Terms') }}</label>
                                <div>{{ $quotation->payment_terms }}</div>
                            </div>
                        @endif
                        @if($quotation->warranty_terms)
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">{{ t('Warranty Terms') }}</label>
                                <div>{{ $quotation->warranty_terms }}</div>
                            </div>
                        @endif
                        @if($quotation->notes)
                            <div class="col-12 mb-3">
                                <label class="text-muted small">{{ t('Notes') }}</label>
                                <div class="text-muted">{{ $quotation->notes }}</div>
                            </div>
                        @endif
                        <div class="col-md-6">
                            <label class="text-muted small">{{ t('Created By') }}</label>
                            <div>{{ $quotation->creator->name ?? '-' }}</div>
                            <small class="text-muted">{{ $quotation->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items Table -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">{{ t('Quoted Items') }}</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ t('Item Name') }}</th>
                                    <th class="text-end">{{ t('Quantity') }}</th>
                                    <th>{{ t('Unit') }}</th>
                                    <th class="text-end">{{ t('Unit Price') }}</th>
                                    <th class="text-end">{{ t('Total') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($quotation->items as $item)
                                    <tr>
                                        <td>
                                            <div class="fw-medium">{{ $item->item_name }}</div>
                                            @if($item->description)
                                                <small class="text-muted">{{ $item->description }}</small>
                                            @endif
                                            @if($item->purchaseRequisitionItem)
                                                <br><small class="text-muted">{{ t('From PR') }}: {{ $item->purchaseRequisitionItem->item_name }}</small>
                                            @endif
                                        </td>
                                        <td class="text-end">{{ number_format($item->quantity, 2) }}</td>
                                        <td>{{ $item->unit }}</td>
                                        <td class="text-end">{{ number_format($item->unit_price, 2) }}</td>
                                        <td class="text-end fw-medium">{{ number_format($item->line_total, 2) }} ₭</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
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
            <!-- Scores Card -->
            @if($quotation->overall_score !== null)
                <div class="card mb-4 border-primary">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">{{ t('Evaluation Scores') }}</h5>
                    </div>
                    <div class="card-body">
                        <!-- Overall Score -->
                        <div class="text-center mb-4">
                            <div class="display-4 fw-bold text-primary">{{ number_format($quotation->overall_score, 1) }}</div>
                            <div class="text-muted">{{ t('Overall Score') }}</div>
                            <div class="progress mt-2" style="height: 10px;">
                                <div class="progress-bar bg-primary" style="width: {{ $quotation->overall_score }}%"></div>
                            </div>
                        </div>

                        <hr>

                        <!-- Price Score -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-medium">
                                    <i class="bi bi-cash text-success me-2"></i>{{ t('Price Score') }}
                                </span>
                                <span class="badge bg-success">{{ number_format($quotation->price_score ?? 0, 1) }}/100</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-success" style="width: {{ $quotation->price_score ?? 0 }}%"></div>
                            </div>
                            <small class="text-muted">{{ t('Lower price = higher score') }}</small>
                        </div>

                        <!-- Delivery Score -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-medium">
                                    <i class="bi bi-truck text-info me-2"></i>{{ t('Delivery Score') }}
                                </span>
                                <span class="badge bg-info">{{ number_format($quotation->delivery_score ?? 0, 1) }}/100</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-info" style="width: {{ $quotation->delivery_score ?? 0 }}%"></div>
                            </div>
                            <small class="text-muted">{{ t('Faster delivery = higher score') }}</small>
                        </div>

                        <div class="alert alert-info mb-0 small">
                            <i class="bi bi-info-circle me-2"></i>
                            {{ t('Overall score is weighted: 60% price, 40% delivery') }}
                        </div>
                    </div>
                </div>
            @endif

            <!-- Price Summary -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">{{ t('Price Summary') }}</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">{{ t('Subtotal') }}:</span>
                        <span class="fw-medium">{{ number_format($quotation->subtotal, 2) }} ₭</span>
                    </div>
                    @if($quotation->tax_amount > 0)
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">{{ t('Tax') }}:</span>
                            <span>{{ number_format($quotation->tax_amount, 2) }} ₭</span>
                        </div>
                    @endif
                    @if($quotation->discount_amount > 0)
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>{{ t('Discount') }}:</span>
                            <span>-{{ number_format($quotation->discount_amount, 2) }} ₭</span>
                        </div>
                    @endif
                    @if($quotation->shipping_cost > 0)
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">{{ t('Shipping') }}:</span>
                            <span>{{ number_format($quotation->shipping_cost, 2) }} ₭</span>
                        </div>
                    @endif
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold">{{ t('Total Amount') }}:</span>
                        <span class="fw-bold fs-5 text-primary">{{ number_format($quotation->total_amount, 2) }} ₭</span>
                    </div>
                </div>
            </div>

            <!-- Vendor Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">{{ t('Vendor Information') }}</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">{{ t('Vendor Name') }}</label>
                        <div class="fw-medium">
                            <a href="{{ route('procurement.vendors.show', $quotation->vendor) }}" class="text-decoration-none">
                                {{ $quotation->vendor->name }}
                            </a>
                        </div>
                    </div>
                    @if($quotation->vendor->email)
                        <div class="mb-3">
                            <label class="text-muted small">{{ t('Email') }}</label>
                            <div>{{ $quotation->vendor->email }}</div>
                        </div>
                    @endif
                    @if($quotation->vendor->phone)
                        <div class="mb-3">
                            <label class="text-muted small">{{ t('Phone') }}</label>
                            <div>{{ $quotation->vendor->phone }}</div>
                        </div>
                    @endif
                    @if($quotation->vendor->rating > 0)
                        <div class="mb-3">
                            <label class="text-muted small">{{ t('Rating') }}</label>
                            <div>
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $i <= $quotation->vendor->rating ? '-fill text-warning' : '' }}"></i>
                                @endfor
                                <span class="ms-2">{{ number_format($quotation->vendor->rating, 1) }}/5.0</span>
                            </div>
                        </div>
                    @endif
                    @if($quotation->vendor->is_verified)
                        <div>
                            <span class="badge bg-success">
                                <i class="bi bi-patch-check me-1"></i>{{ t('Verified Vendor') }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Rejection Information -->
            @if($quotation->status === 'rejected' && $quotation->rejection_reason)
                <div class="card border-danger mb-4">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">{{ t('Rejection Information') }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <label class="text-muted small">{{ t('Rejected At') }}</label>
                            <div>{{ $quotation->rejected_at ? \Carbon\Carbon::parse($quotation->rejected_at)->format('d/m/Y H:i') : '-' }}</div>
                        </div>
                        <div>
                            <label class="text-muted small">{{ t('Reason') }}</label>
                            <div class="text-muted">{{ $quotation->rejection_reason }}</div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Select Modal -->
@can('select', $quotation)
    @if($quotation->status === 'under_review' && !$quotation->is_selected)
        <div class="modal fade" id="selectModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('procurement.quotations.select', $quotation) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">{{ t('Select Quotation') }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>
                                {{ t('Selecting this quotation will deselect any other quotations for this requisition') }}
                            </div>

                            <div class="mb-3">
                                <label for="selection_reason" class="form-label">{{ t('Selection Reason') }}</label>
                                <textarea name="selection_reason" id="selection_reason" class="form-control" rows="3" placeholder="{{ t('Optional: Explain why this quotation was selected') }}"></textarea>
                            </div>

                            <!-- Summary -->
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="mb-3">{{ t('Summary') }}</h6>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">{{ t('Vendor') }}:</span>
                                        <span class="fw-medium">{{ $quotation->vendor->name }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">{{ t('Total Amount') }}:</span>
                                        <span class="fw-medium">{{ number_format($quotation->total_amount, 2) }} ₭</span>
                                    </div>
                                    @if($quotation->overall_score !== null)
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">{{ t('Overall Score') }}:</span>
                                            <span class="fw-medium">{{ number_format($quotation->overall_score, 1) }}/100</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ t('Cancel') }}</button>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-star-fill me-1"></i>{{ t('Select This Quotation') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endcan

<!-- Reject Modal -->
@can('update', $quotation)
    @if(in_array($quotation->status, ['draft', 'submitted', 'received']))
        <div class="modal fade" id="rejectModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('procurement.quotations.reject', $quotation) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">{{ t('Reject Quotation') }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                {{ t('Are you sure you want to reject this quotation?') }}
                            </div>

                            <div class="mb-3">
                                <label for="rejection_reason" class="form-label">{{ t('Rejection Reason') }} <span class="text-danger">*</span></label>
                                <textarea name="rejection_reason" id="rejection_reason" class="form-control" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ t('Cancel') }}</button>
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-x-circle me-1"></i>{{ t('Reject Quotation') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endcan
@endsection
