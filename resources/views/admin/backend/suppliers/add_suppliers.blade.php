@extends('admin.admin_master')
@section('admin')

@include('admin.backend.partials.colorful-form-styles')

@php
    $statusLabel = $errors->any() ? 'Check form' : 'Ready';
@endphp

<div class="content entry-page" style="--entry-primary: #12314a; --entry-secondary: #62b7e5; --entry-primary-rgb: 18, 49, 74; --entry-soft: rgba(98, 183, 229, 0.14);">

    <div class="container-xxl">

        <div class="entry-hero">
            <div class="d-flex align-items-lg-center justify-content-between gap-3 flex-lg-row flex-column">
                <div>
                    <span class="entry-hero__eyebrow">Procurement Contact</span>
                    <h4 class="entry-hero__title">Add Supplier</h4>
                    <p class="entry-hero__subtitle">Capture supplier contact details so purchase records and follow-ups stay organized from the start.</p>
                </div>

                <a href="{{ route('all.suppliers') }}" class="btn entry-link-btn">View Suppliers</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl-4">
                <div class="card entry-mini-card entry-mini-card--blue">
                    <div class="card-body">
                        <span class="entry-mini-label">Contact Fields</span>
                        <span class="entry-mini-value">4</span>
                        <span class="entry-mini-hint">Name, phone, email, and address</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card entry-mini-card entry-mini-card--green">
                    <div class="card-body">
                        <span class="entry-mini-label">Purpose</span>
                        <span class="entry-mini-value">Purchases</span>
                        <span class="entry-mini-hint">Used directly in procurement entries</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card entry-mini-card entry-mini-card--amber">
                    <div class="card-body">
                        <span class="entry-mini-label">Status</span>
                        <span class="entry-mini-value">{{ $statusLabel }}</span>
                        <span class="entry-mini-hint">{{ $errors->any() ? $errors->count() . ' field(s) need attention' : 'Supplier profile can be saved now' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card entry-panel">
                    <div class="card-header">
                        <div class="entry-panel-title">Supplier Form</div>
                        <div class="entry-panel-text">Keep supplier records complete so purchase history and communications remain easy to track.</div>
                    </div>

                    <div class="card-body">
                        <div class="entry-callout mb-4">
                            <strong>Tip:</strong> accurate phone and email details make procurement follow-up much faster later.
                        </div>

                        <form action="{{ route('store.supplier') }}" method="POST" class="row g-3 entry-form">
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
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" placeholder="Phone" value="{{ old('phone') }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="address" class="form-label">Address</label>
                                <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" placeholder="Address" value="{{ old('address') }}" required>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <div class="entry-action-row">
                                    <a href="{{ route('all.suppliers') }}" class="btn entry-secondary-btn">View Suppliers</a>
                                    <button class="btn entry-submit-btn" type="submit">Add Supplier</button>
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
