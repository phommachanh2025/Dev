@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-2">{{ t('Quotations') }}</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ t('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ t('Quotations') }}</li>
                </ol>
            </nav>
        </div>

        <div class="d-flex gap-2">
            @can('create', App\Models\Quotation::class)
                <a href="{{ route('procurement.quotations.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>{{ t('New Quotation') }}
                </a>
            @endcan
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-primary">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-file-text text-primary" style="font-size: 2rem;"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="text-muted small">{{ t('Total Quotations') }}</div>
                            <h4 class="mb-0">{{ App\Models\Quotation::count() }}</h4>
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
                            <i class="bi bi-hourglass-split text-info" style="font-size: 2rem;"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="text-muted small">{{ t('Under Review') }}</div>
                            <h4 class="mb-0">{{ App\Models\Quotation::where('status', 'under_review')->count() }}</h4>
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
                            <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="text-muted small">{{ t('Selected') }}</div>
                            <h4 class="mb-0">{{ App\Models\Quotation::where('is_selected', true)->count() }}</h4>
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
                            <i class="bi bi-clock-history text-warning" style="font-size: 2rem;"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="text-muted small">{{ t('Expired') }}</div>
                            <h4 class="mb-0">{{ App\Models\Quotation::where('status', 'expired')->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('procurement.quotations.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted">{{ t('Search') }}</label>
                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="{{ t('Quotation number, vendor ref...') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted">{{ t('Status') }}</label>
                    <select name="status" class="form-select">
                        <option value="">{{ t('All Statuses') }}</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                                {{ t(ucfirst($status)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted">{{ t('Vendor') }}</label>
                    <select name="vendor_id" class="form-select">
                        <option value="">{{ t('All Vendors') }}</option>
                        @foreach($vendors as $vendor)
                            <option value="{{ $vendor->id }}" {{ request('vendor_id') == $vendor->id ? 'selected' : '' }}>
                                {{ $vendor->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted">{{ t('Purchase Requisition') }}</label>
                    <select name="purchase_requisition_id" class="form-select">
                        <option value="">{{ t('All PRs') }}</option>
                        @foreach($requisitions as $pr)
                            <option value="{{ $pr->id }}" {{ request('purchase_requisition_id') == $pr->id ? 'selected' : '' }}>
                                {{ $pr->pr_number }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-1">
                    <label class="form-label small text-muted d-block">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel"></i>
                    </button>
                </div>
            </form>

            @if(request()->hasAny(['search', 'status', 'vendor_id', 'purchase_requisition_id']))
                <div class="mt-3">
                    <a href="{{ route('procurement.quotations.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-x-circle me-1"></i>{{ t('Clear Filters') }}
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Quotations List -->
    <div class="row">
        @forelse($quotations as $quotation)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 hover-shadow">
                    <div class="card-body">
                        <!-- Header -->
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="mb-1 font-monospace">{{ $quotation->quotation_number }}</h5>
                                @if($quotation->vendor_quotation_ref)
                                    <small class="text-muted">{{ t('Ref') }}: {{ $quotation->vendor_quotation_ref }}</small>
                                @endif
                            </div>
                            <div class="text-end">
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
                                <span class="badge bg-{{ $statusColor }} mb-1">{{ t(ucfirst(str_replace('_', ' ', $quotation->status))) }}</span>
                                @if($quotation->is_selected)
                                    <br>
                                    <span class="badge bg-success">
                                        <i class="bi bi-star-fill"></i> {{ t('Selected') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Vendor -->
                        <div class="mb-3">
                            <div class="d-flex align-items-center text-muted mb-2">
                                <i class="bi bi-building me-2"></i>
                                <a href="{{ route('procurement.vendors.show', $quotation->vendor) }}" class="text-decoration-none">
                                    {{ $quotation->vendor->name }}
                                </a>
                            </div>
                            <div class="d-flex align-items-center text-muted">
                                <i class="bi bi-file-earmark-text me-2"></i>
                                <a href="{{ route('procurement.requisitions.show', $quotation->purchaseRequisition) }}" class="text-decoration-none font-monospace small">
                                    {{ $quotation->purchaseRequisition->pr_number }}
                                </a>
                            </div>
                        </div>

                        <!-- Amount -->
                        <div class="mb-3">
                            <div class="h4 text-primary mb-0">{{ number_format($quotation->total_amount, 2) }} ₭</div>
                            <small class="text-muted">{{ $quotation->items->count() }} {{ t('items') }}</small>
                        </div>

                        <!-- Scores -->
                        @if($quotation->overall_score !== null)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="small text-muted">{{ t('Overall Score') }}</span>
                                    <span class="badge bg-primary">{{ number_format($quotation->overall_score, 1) }}/100</span>
                                </div>
                                <div class="progress mb-2" style="height: 6px;">
                                    <div class="progress-bar bg-primary" style="width: {{ $quotation->overall_score }}%"></div>
                                </div>
                                <div class="d-flex justify-content-between small text-muted">
                                    <span>
                                        <i class="bi bi-cash"></i> {{ number_format($quotation->price_score ?? 0, 1) }}
                                    </span>
                                    <span>
                                        <i class="bi bi-truck"></i> {{ number_format($quotation->delivery_score ?? 0, 1) }}
                                    </span>
                                </div>
                            </div>
                        @endif

                        <!-- Details Grid -->
                        <div class="row g-2 small mb-3">
                            @if($quotation->delivery_days)
                                <div class="col-6">
                                    <div class="text-muted">{{ t('Delivery Time') }}</div>
                                    <div class="fw-medium">{{ $quotation->delivery_days }} {{ t('days') }}</div>
                                </div>
                            @endif
                            @if($quotation->valid_until)
                                <div class="col-6">
                                    <div class="text-muted">{{ t('Valid Until') }}</div>
                                    <div class="fw-medium">{{ \Carbon\Carbon::parse($quotation->valid_until)->format('d/m/Y') }}</div>
                                </div>
                            @endif
                            <div class="col-6">
                                <div class="text-muted">{{ t('Submitted') }}</div>
                                <div class="fw-medium">{{ $quotation->created_at->format('d/m/Y') }}</div>
                            </div>
                        </div>

                        <!-- Action Button -->
                        <a href="{{ route('procurement.quotations.show', $quotation) }}" class="btn btn-sm btn-outline-primary w-100">
                            <i class="bi bi-eye me-1"></i>{{ t('View Details') }}
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-3 mb-0">{{ t('No quotations found') }}</p>
                        @can('create', App\Models\Quotation::class)
                            <a href="{{ route('procurement.quotations.create') }}" class="btn btn-primary mt-3">
                                <i class="bi bi-plus-circle me-1"></i>{{ t('Create First Quotation') }}
                            </a>
                        @endcan
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($quotations->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $quotations->links() }}
        </div>
    @endif
</div>

<style>
.hover-shadow {
    transition: box-shadow 0.3s ease;
}

.hover-shadow:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}
</style>
@endsection
