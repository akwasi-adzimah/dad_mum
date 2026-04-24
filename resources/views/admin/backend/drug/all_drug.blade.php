@extends('admin.admin_master')
@section('admin')

@include('admin.backend.partials.colorful-listing-styles')

@php
    $totalDrugs = $drugs->count();
    $totalStock = $drugs->sum('stock');
    $inventoryCost = $drugs->sum(fn ($drug) => (float) $drug->cost * (int) $drug->stock);
    $lowStockCount = $drugs->filter(fn ($drug) => (int) $drug->stock <= 10)->count();
@endphp

<div class="content listing-page" style="--listing-primary: #29aa85; --listing-secondary: #62b7e5; --listing-soft: rgba(41, 170, 133, 0.14);">

    <div class="container-xxl">

        <div class="listing-hero">
            <div class="d-flex align-items-lg-center justify-content-between gap-3 flex-lg-row flex-column">
                <div>
                    <span class="listing-hero__eyebrow">Drug Inventory</span>
                    <h4 class="listing-hero__title">All Drugs</h4>
                    <p class="listing-hero__subtitle mb-0">Stay on top of pricing, cost, and available stock across the pharmacy shelf.</p>
                </div>

                <a href="{{ route('add.drug') }}" class="btn listing-add-btn">Add Drug</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--green">
                    <div class="card-body">
                        <span class="listing-stat-label">Catalog Size</span>
                        <span class="listing-stat-value">{{ number_format($totalDrugs) }}</span>
                        <span class="listing-stat-hint">Drugs currently listed</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--blue">
                    <div class="card-body">
                        <span class="listing-stat-label">Stock Units</span>
                        <span class="listing-stat-value">{{ number_format($totalStock) }}</span>
                        <span class="listing-stat-hint">Units available in store</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--amber">
                    <div class="card-body">
                        <span class="listing-stat-label">Cost Book</span>
                        <span class="listing-stat-value">{{ number_format($inventoryCost, 2) }}</span>
                        <span class="listing-stat-hint">Total stock valued by cost</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--pink">
                    <div class="card-body">
                        <span class="listing-stat-label">Low Stock</span>
                        <span class="listing-stat-value">{{ number_format($lowStockCount) }}</span>
                        <span class="listing-stat-hint">Drugs at 10 units or less</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card listing-panel">

                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <div class="listing-panel-title">Drug Inventory Table</div>
                            <div class="listing-panel-text">Scan product pricing and stock position at a glance.</div>
                        </div>
                        <span class="listing-badge listing-badge--green">{{ number_format($totalDrugs) }} listed</span>
                    </div>

                    <div class="card-body">
                        <table id="datatable" class="table align-middle table-bordered dt-responsive table-responsive nowrap listing-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Cost</th>
                                    <th>Stock</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($drugs as $item)
                                    @php
                                        $stock = (int) $item->stock;
                                        $stockBadge = match (true) {
                                            $stock <= 0 => 'listing-badge--red',
                                            $stock <= 10 => 'listing-badge--amber',
                                            default => 'listing-badge--green',
                                        };
                                    @endphp
                                    <tr>
                                        <td><span class="listing-badge listing-badge--blue">#{{ $item->id }}</span></td>
                                        <td class="fw-semibold">{{ $item->name }}</td>
                                        <td>{{ number_format((float) $item->price, 2) }}</td>
                                        <td>{{ number_format((float) $item->cost, 2) }}</td>
                                        <td><span class="listing-badge {{ $stockBadge }}">{{ number_format($stock) }}</span></td>
                                        <td>
                                            <div class="listing-actions d-flex flex-wrap gap-2">
                                                <a href="{{ route('edit.drug', $item->id) }}" class="btn btn-success btn-sm">Edit</a>
                                                <form action="{{ route('delete.drug', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        data-confirm-delete
                                                        data-confirm-title="Delete drug?"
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
