@extends('admin.admin_master')
@section('admin')

@include('admin.backend.partials.colorful-form-styles')

@php
    $statusLabel = $errors->any() ? 'Check form' : 'Ready';
@endphp

<div class="content entry-page" style="--entry-primary: #29aa85; --entry-secondary: #62b7e5; --entry-primary-rgb: 41, 170, 133; --entry-soft: rgba(41, 170, 133, 0.14);">

    <div class="container-xxl">

        <div class="entry-hero">
            <div class="d-flex align-items-lg-center justify-content-between gap-3 flex-lg-row flex-column">
                <div>
                    <span class="entry-hero__eyebrow">Inventory Setup</span>
                    <h4 class="entry-hero__title">Add Drug</h4>
                    <p class="entry-hero__subtitle">Enter pricing, cost, and opening stock details so the drug is ready for purchases and prescriptions.</p>
                </div>

                <a href="{{ route('all.drugs') }}" class="btn entry-link-btn">View Drugs</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl-4">
                <div class="card entry-mini-card entry-mini-card--green">
                    <div class="card-body">
                        <span class="entry-mini-label">Pricing</span>
                        <span class="entry-mini-value">Sell + Cost</span>
                        <span class="entry-mini-hint">Capture both retail price and internal cost</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card entry-mini-card entry-mini-card--blue">
                    <div class="card-body">
                        <span class="entry-mini-label">Opening Stock</span>
                        <span class="entry-mini-value">Required</span>
                        <span class="entry-mini-hint">Set the starting quantity available</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card entry-mini-card entry-mini-card--amber">
                    <div class="card-body">
                        <span class="entry-mini-label">Status</span>
                        <span class="entry-mini-value">{{ $statusLabel }}</span>
                        <span class="entry-mini-hint">{{ $errors->any() ? $errors->count() . ' field(s) need attention' : 'Drug record can be saved now' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card entry-panel">
                    <div class="card-header">
                        <div class="entry-panel-title">Drug Entry Form</div>
                        <div class="entry-panel-text">These values drive sales pricing, purchase costing, and stock availability across the system.</div>
                    </div>

                    <div class="card-body">
                        <div class="entry-callout mb-4">
                            <strong>Tip:</strong> keep cost and price current so purchase totals and dispensing decisions stay reliable.
                        </div>

                        <form action="{{ route('store.drug') }}" method="POST" class="row g-3 entry-form">
                            @csrf
                            @if ($errors->any())
                                <div class="col-12">
                                    <div class="alert alert-danger mb-0">
                                        Please fix the highlighted fields and submit again.
                                    </div>
                                </div>
                            @endif
                            <div class="col-md-6">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="price" class="form-label">Price</label>
                                <input type="text" class="form-control @error('price') is-invalid @enderror" id="price" name="price" placeholder="Price" value="{{ old('price') }}" required>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="cost" class="form-label">Cost</label>
                                <input type="text" class="form-control @error('cost') is-invalid @enderror" id="cost" name="cost" placeholder="Cost" value="{{ old('cost') }}" required>
                                @error('cost')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="stock" class="form-label">Stock</label>
                                <input type="text" class="form-control @error('stock') is-invalid @enderror" id="stock" name="stock" placeholder="Stock" value="{{ old('stock') }}" required>
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <div class="entry-action-row">
                                    <a href="{{ route('all.drugs') }}" class="btn entry-secondary-btn">View Drugs</a>
                                    <button class="btn entry-submit-btn" type="submit">Add Drug</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
