@extends('admin.admin_master')
@section('admin')

@include('admin.backend.partials.colorful-listing-styles')

@php
    $itemCount = $purchase->items->count();
    $totalUnits = $purchase->items->sum('quantity');
@endphp

<div class="content listing-page" style="--listing-primary: #29aa85; --listing-secondary: #537aef; --listing-soft: rgba(41, 170, 133, 0.14);">

    <div class="container-xxl">

        <div class="listing-hero">
            <div class="d-flex align-items-lg-center justify-content-between gap-3 flex-lg-row flex-column">
                <div>
                    <span class="listing-hero__eyebrow">Purchase Details</span>
                    <h4 class="listing-hero__title">Purchase #{{ $purchase->id }}</h4>
                    <p class="listing-hero__subtitle mb-0">Review supplier, totals, and item lines for this procurement record in one place.</p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('all.purchases') }}" class="btn listing-add-btn">Back to Purchases</a>
                    <a href="{{ route('edit.purchase', $purchase->id) }}" class="btn listing-add-btn">Edit Purchase</a>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--blue">
                    <div class="card-body">
                        <span class="listing-stat-label">Date</span>
                        <span class="listing-stat-value">{{ optional($purchase->date)->format('d M') ?? 'N/A' }}</span>
                        <span class="listing-stat-hint">{{ optional($purchase->date)->format('Y') ?? 'No purchase date' }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--green">
                    <div class="card-body">
                        <span class="listing-stat-label">Supplier</span>
                        <span class="listing-stat-value">{{ $purchase->supplier?->name ?? 'N/A' }}</span>
                        <span class="listing-stat-hint">Linked supplier record</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--amber">
                    <div class="card-body">
                        <span class="listing-stat-label">Items</span>
                        <span class="listing-stat-value">{{ number_format($itemCount) }}</span>
                        <span class="listing-stat-hint">{{ number_format($totalUnits) }} total units in this purchase</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--pink">
                    <div class="card-body">
                        <span class="listing-stat-label">Grand Total</span>
                        <span class="listing-stat-value">GHS {{ number_format((float) $purchase->grand_total, 2) }}</span>
                        <span class="listing-stat-hint">Calculated purchase value</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-4">
                <div class="card listing-panel">
                    <div class="card-header">
                        <div class="listing-panel-title">Purchase Summary</div>
                        <div class="listing-panel-text">Header information saved with this purchase.</div>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <span class="d-block text-muted small">Purchase ID</span>
                            <span class="fw-semibold"><span class="listing-badge listing-badge--blue">#{{ $purchase->id }}</span></span>
                        </div>
                        <div class="mb-3">
                            <span class="d-block text-muted small">Date</span>
                            <span class="fw-semibold">{{ optional($purchase->date)->format('d M Y') ?? 'N/A' }}</span>
                        </div>
                        <div class="mb-3">
                            <span class="d-block text-muted small">Supplier</span>
                            <span class="fw-semibold">{{ $purchase->supplier?->name ?? 'Supplier #' . $purchase->supplier_id }}</span>
                        </div>
                        <div class="mb-3">
                            <span class="d-block text-muted small">Grand Total</span>
                            <span class="fw-semibold"><span class="listing-badge listing-badge--green">GHS {{ number_format((float) $purchase->grand_total, 2) }}</span></span>
                        </div>
                        <div class="mb-0">
                            <span class="d-block text-muted small">Note</span>
                            <span class="fw-semibold">{{ $purchase->note ?: 'No note added' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="card listing-panel">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <div class="listing-panel-title">Purchase Items</div>
                            <div class="listing-panel-text">Every drug line captured in this purchase.</div>
                        </div>
                        <span class="listing-badge listing-badge--green">{{ number_format($itemCount) }} item rows</span>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle listing-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Drug</th>
                                        <th>Unit Cost</th>
                                        <th>Quantity</th>
                                        <th>Subtotal</th>
                                        <th>Stock After Purchase</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($purchase->items as $index => $item)
                                        <tr>
                                            <td><span class="listing-badge listing-badge--blue">{{ $index + 1 }}</span></td>
                                            <td class="fw-semibold">{{ $item->drug?->name ?? 'Drug #' . $item->drug_id }}</td>
                                            <td>GHS {{ number_format((float) $item->cost, 2) }}</td>
                                            <td><span class="listing-badge listing-badge--amber">{{ number_format($item->quantity) }}</span></td>
                                            <td><span class="listing-badge listing-badge--green">GHS {{ number_format((float) $item->subtotal, 2) }}</span></td>
                                            <td>{{ $item->stock }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No purchase items found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
