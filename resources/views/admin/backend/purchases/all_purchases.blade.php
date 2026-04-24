@extends('admin.admin_master')
@section('admin')

@include('admin.backend.partials.colorful-listing-styles')

@php
    $grandTotalSum = $purchases->sum(fn ($purchase) => (float) $purchase->grand_total);
    $totalPurchases = $purchases->count();
    $supplierCount = $purchases->pluck('supplier_id')->filter()->unique()->count();
    $monthPurchaseCount = $purchases->filter(fn ($purchase) => optional($purchase->date)->format('Y-m') === now()->format('Y-m'))->count();
@endphp

<div class="content listing-page" style="--listing-primary: #29aa85; --listing-secondary: #537aef; --listing-soft: rgba(41, 170, 133, 0.14);">

    <div class="container-xxl">

        <div class="listing-hero">
            <div class="d-flex align-items-lg-center justify-content-between gap-3 flex-lg-row flex-column">
                <div>
                    <span class="listing-hero__eyebrow">Procurement Log</span>
                    <h4 class="listing-hero__title">All Purchases</h4>
                    <p class="listing-hero__subtitle mb-0">Review purchase history, total spend, and supplier activity with a cleaner summary view.</p>
                </div>

                <a href="{{ route('add.purchase') }}" class="btn listing-add-btn">Add Purchase</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--green">
                    <div class="card-body">
                        <span class="listing-stat-label">Purchases</span>
                        <span class="listing-stat-value">{{ number_format($totalPurchases) }}</span>
                        <span class="listing-stat-hint">Recorded purchase entries</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--blue">
                    <div class="card-body">
                        <span class="listing-stat-label">Grand Total</span>
                        <span class="listing-stat-value">GHS {{ number_format($grandTotalSum, 2) }}</span>
                        <span class="listing-stat-hint">Combined spend across all purchases</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--amber">
                    <div class="card-body">
                        <span class="listing-stat-label">Suppliers Used</span>
                        <span class="listing-stat-value">{{ number_format($supplierCount) }}</span>
                        <span class="listing-stat-hint">Unique suppliers referenced</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--pink">
                    <div class="card-body">
                        <span class="listing-stat-label">{{ now()->format('M Y') }}</span>
                        <span class="listing-stat-value">{{ number_format($monthPurchaseCount) }}</span>
                        <span class="listing-stat-hint">Purchases created this month</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card listing-panel">

                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <div class="listing-panel-title">Purchase Table</div>
                            <div class="listing-panel-text">Track dates, suppliers, and total values for every procurement entry.</div>
                        </div>
                        <span class="listing-badge listing-badge--green">As of {{ now()->format('d M Y') }}</span>
                    </div>

                    <div class="card-body">
                        <table id="datatable" class="table align-middle table-bordered dt-responsive table-responsive nowrap listing-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Date</th>
                                    <th>Supplier</th>
                                    <th>Grand Total</th>
                                    <th>Note</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($purchases as $item)
                                    <tr>
                                        <td><span class="listing-badge listing-badge--blue">#{{ $item->id }}</span></td>
                                        <td>{{ optional($item->date)->format('d M Y') ?? 'N/A' }}</td>
                                        <td class="fw-semibold">{{ $item->supplier?->name ?? 'Supplier #' . $item->supplier_id }}</td>
                                        <td><span class="listing-badge listing-badge--green">GHS {{ number_format((float) $item->grand_total, 2) }}</span></td>
                                        <td class="listing-muted">{{ $item->note ?: 'No note added' }}</td>
                                        <td>
                                            <div class="listing-actions d-flex flex-wrap gap-2">
                                                <a href="{{ route('view.purchase', $item->id) }}" class="btn listing-action-view btn-sm">View</a>
                                                <a href="{{ route('edit.purchase', $item->id) }}" class="btn btn-success btn-sm">Edit</a>
                                                <form action="{{ route('delete.purchase', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        data-confirm-delete
                                                        data-confirm-title="Delete purchase?"
                                                        data-confirm-text="This action cannot be undone."
                                                        data-confirm-button="Yes, delete"
                                                    >
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

    </div>

</div>

@endsection
