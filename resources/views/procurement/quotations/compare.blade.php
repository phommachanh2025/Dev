@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-2">{{ t('Compare Quotations') }}</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ t('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('procurement.quotations.index') }}">{{ t('Quotations') }}</a></li>
                    <li class="breadcrumb-item active">{{ t('Compare') }}</li>
                </ol>
            </nav>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('procurement.requisitions.show', $requisition) }}" class="btn btn-outline-primary">
                <i class="bi bi-file-earmark-text me-1"></i>{{ t('View Requisition') }}
            </a>
            <a href="{{ route('procurement.quotations.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>{{ t('Back to List') }}
            </a>
        </div>
    </div>

    <!-- Requisition Information -->
    <div class="card mb-4 border-primary">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-2">{{ t('Purchase Requisition') }}: <span class="font-monospace">{{ $requisition->pr_number }}</span></h5>
                    <div class="d-flex gap-4 text-muted">
                        <div>
                            <i class="bi bi-box-seam me-1"></i>
                            {{ $requisition->items->count() }} {{ t('items') }}
                        </div>
                        <div>
                            <i class="bi bi-calendar me-1"></i>
                            {{ t('Required') }}: {{ \Carbon\Carbon::parse($requisition->required_date)->format('d/m/Y') }}
                        </div>
                        <div>
                            <i class="bi bi-person me-1"></i>
                            {{ $requisition->requester->name ?? '-' }}
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <div class="text-muted small">{{ t('Comparing') }}</div>
                    <div class="display-6 fw-bold text-primary">{{ $quotations->count() }}</div>
                    <div class="text-muted">{{ t('Quotations') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Comparison Cards -->
    <div class="row g-4 mb-4">
        @foreach($quotations as $index => $quotation)
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 {{ $quotation->is_selected ? 'border-success border-2' : ($index === 0 ? 'border-primary border-2' : '') }}">
                    <!-- Card Header -->
                    <div class="card-header {{ $quotation->is_selected ? 'bg-success text-white' : ($index === 0 ? 'bg-primary text-white' : '') }}">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                @if($index === 0 && !$quotation->is_selected)
                                    <i class="bi bi-trophy me-2"></i>
                                @endif
                                @if($quotation->is_selected)
                                    <i class="bi bi-star-fill me-2"></i>
                                @endif
                                {{ $quotation->vendor->name }}
                            </h5>
                            @if($index === 0 && !$quotation->is_selected)
                                <span class="badge bg-warning text-dark">{{ t('Best Score') }}</span>
                            @endif
                            @if($quotation->is_selected)
                                <span class="badge bg-light text-success">{{ t('Selected') }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Quotation Number -->
                        <div class="mb-3">
                            <small class="text-muted">{{ t('Quotation Number') }}</small>
                            <div class="font-monospace">{{ $quotation->quotation_number }}</div>
                        </div>

                        <!-- Overall Score -->
                        @if($quotation->overall_score !== null)
                            <div class="text-center mb-4 p-3 bg-light rounded">
                                <div class="display-5 fw-bold {{ $index === 0 && !$quotation->is_selected ? 'text-primary' : 'text-dark' }}">
                                    {{ number_format($quotation->overall_score, 1) }}
                                </div>
                                <div class="text-muted small">{{ t('Overall Score') }} / 100</div>
                                <div class="progress mt-2" style="height: 8px;">
                                    <div class="progress-bar {{ $index === 0 && !$quotation->is_selected ? 'bg-primary' : 'bg-secondary' }}"
                                         style="width: {{ $quotation->overall_score }}%"></div>
                                </div>
                            </div>
                        @endif

                        <!-- Price Score -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small fw-medium">
                                    <i class="bi bi-cash text-success me-1"></i>{{ t('Price Score') }}
                                </span>
                                <span class="badge bg-success">{{ number_format($quotation->price_score ?? 0, 1) }}</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: {{ $quotation->price_score ?? 0 }}%"></div>
                            </div>
                        </div>

                        <!-- Delivery Score -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small fw-medium">
                                    <i class="bi bi-truck text-info me-1"></i>{{ t('Delivery Score') }}
                                </span>
                                <span class="badge bg-info">{{ number_format($quotation->delivery_score ?? 0, 1) }}</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-info" style="width: {{ $quotation->delivery_score ?? 0 }}%"></div>
                            </div>
                        </div>

                        <hr>

                        <!-- Total Amount -->
                        <div class="mb-3">
                            <small class="text-muted">{{ t('Total Amount') }}</small>
                            <div class="h4 mb-0 text-primary">{{ number_format($quotation->total_amount, 2) }} ₭</div>
                        </div>

                        <!-- Details Grid -->
                        <div class="row g-2 small mb-3">
                            <div class="col-6">
                                <div class="text-muted">{{ t('Items') }}</div>
                                <div class="fw-medium">{{ $quotation->items->count() }}</div>
                            </div>
                            @if($quotation->delivery_days)
                                <div class="col-6">
                                    <div class="text-muted">{{ t('Delivery Time') }}</div>
                                    <div class="fw-medium">{{ $quotation->delivery_days }} {{ t('days') }}</div>
                                </div>
                            @endif
                            @if($quotation->payment_terms)
                                <div class="col-12">
                                    <div class="text-muted">{{ t('Payment Terms') }}</div>
                                    <div class="fw-medium">{{ $quotation->payment_terms }}</div>
                                </div>
                            @endif
                            @if($quotation->warranty_terms)
                                <div class="col-12">
                                    <div class="text-muted">{{ t('Warranty') }}</div>
                                    <div class="fw-medium">{{ $quotation->warranty_terms }}</div>
                                </div>
                            @endif
                            @if($quotation->valid_until)
                                <div class="col-12">
                                    <div class="text-muted">{{ t('Valid Until') }}</div>
                                    <div class="fw-medium">{{ \Carbon\Carbon::parse($quotation->valid_until)->format('d/m/Y') }}</div>
                                </div>
                            @endif
                        </div>

                        <!-- Vendor Rating -->
                        @if($quotation->vendor->rating > 0)
                            <div class="mb-3">
                                <small class="text-muted">{{ t('Vendor Rating') }}</small>
                                <div>
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star{{ $i <= $quotation->vendor->rating ? '-fill text-warning' : '' }}"></i>
                                    @endfor
                                    <span class="ms-2 small">{{ number_format($quotation->vendor->rating, 1) }}/5.0</span>
                                </div>
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2">
                            <a href="{{ route('procurement.quotations.show', $quotation) }}" class="btn btn-sm btn-outline-primary flex-grow-1">
                                <i class="bi bi-eye me-1"></i>{{ t('View') }}
                            </a>
                            @can('select', $quotation)
                                @if(!$quotation->is_selected && $quotation->status === 'under_review')
                                    <form action="{{ route('procurement.quotations.select', $quotation) }}" method="POST" class="flex-grow-1">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success w-100" onclick="return confirm('{{ t('Select this quotation?') }}')">
                                            <i class="bi bi-star-fill me-1"></i>{{ t('Select') }}
                                        </button>
                                    </form>
                                @endif
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Detailed Item Comparison Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">{{ t('Item-by-Item Comparison') }}</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 250px;">{{ t('Item Name') }}</th>
                            <th class="text-center">{{ t('PR Qty') }}</th>
                            @foreach($quotations as $quotation)
                                <th class="text-end {{ $quotation->is_selected ? 'bg-success bg-opacity-10' : '' }}">
                                    <div class="small">{{ $quotation->vendor->name }}</div>
                                    <div class="text-muted small">{{ t('Unit Price') }}</div>
                                </th>
                            @endforeach
                            <th class="text-end bg-light">{{ t('Best Price') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requisition->items as $prItem)
                            <tr>
                                <td>
                                    <div class="fw-medium">{{ $prItem->item_name }}</div>
                                    <small class="text-muted">{{ $prItem->unit }}</small>
                                </td>
                                <td class="text-center">{{ number_format($prItem->quantity, 2) }}</td>

                                @php
                                    $prices = [];
                                    foreach($quotations as $quotation) {
                                        $item = $quotation->items->where('purchase_requisition_item_id', $prItem->id)->first();
                                        if ($item) {
                                            $prices[] = $item->unit_price;
                                        }
                                    }
                                    $bestPrice = $prices ? min($prices) : null;
                                @endphp

                                @foreach($quotations as $quotation)
                                    @php
                                        $item = $quotation->items->where('purchase_requisition_item_id', $prItem->id)->first();
                                    @endphp
                                    <td class="text-end {{ $quotation->is_selected ? 'bg-success bg-opacity-10' : '' }}">
                                        @if($item)
                                            <div class="{{ $item->unit_price == $bestPrice ? 'fw-bold text-success' : '' }}">
                                                {{ number_format($item->unit_price, 2) }} ₭
                                                @if($item->unit_price == $bestPrice)
                                                    <i class="bi bi-star-fill text-warning small"></i>
                                                @endif
                                            </div>
                                            <small class="text-muted">{{ number_format($item->line_total, 2) }} ₭</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                @endforeach

                                <td class="text-end bg-light">
                                    @if($bestPrice !== null)
                                        <div class="fw-bold text-success">{{ number_format($bestPrice, 2) }} ₭</div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach

                        <!-- Totals Row -->
                        <tr class="table-secondary fw-bold">
                            <td colspan="2" class="text-end">{{ t('Total Amount') }}:</td>
                            @php
                                $lowestTotal = $quotations->min('total_amount');
                            @endphp
                            @foreach($quotations as $quotation)
                                <td class="text-end {{ $quotation->is_selected ? 'bg-success bg-opacity-25' : '' }}">
                                    <div class="{{ $quotation->total_amount == $lowestTotal ? 'text-success' : '' }}">
                                        {{ number_format($quotation->total_amount, 2) }} ₭
                                        @if($quotation->total_amount == $lowestTotal)
                                            <i class="bi bi-trophy-fill text-warning"></i>
                                        @endif
                                    </div>
                                </td>
                            @endforeach
                            <td class="text-end bg-light text-success">
                                {{ number_format($lowestTotal, 2) }} ₭
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Scoring Information -->
    <div class="card mt-4 border-info">
        <div class="card-body">
            <h6 class="text-info mb-3">
                <i class="bi bi-info-circle me-2"></i>{{ t('How Scoring Works') }}
            </h6>
            <div class="row">
                <div class="col-md-6">
                    <h6 class="small text-muted mb-2">{{ t('Price Score (60% weight)') }}</h6>
                    <p class="small mb-3">
                        {{ t('Lower prices receive higher scores. The quotation with the lowest total amount gets 100 points, others are scored proportionally.') }}
                    </p>
                </div>
                <div class="col-md-6">
                    <h6 class="small text-muted mb-2">{{ t('Delivery Score (40% weight)') }}</h6>
                    <p class="small mb-3">
                        {{ t('Faster delivery times receive higher scores. The quotation with the shortest delivery time gets 100 points, others are scored proportionally.') }}
                    </p>
                </div>
                <div class="col-12">
                    <div class="alert alert-warning mb-0 small">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        {{ t('The overall score is calculated automatically but should be used as a guide. Consider other factors like vendor reliability, warranty terms, and payment conditions when making your final decision.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card.border-2 {
    border-width: 2px !important;
}

.hover-highlight:hover {
    background-color: rgba(13, 110, 253, 0.05);
}
</style>
@endsection
