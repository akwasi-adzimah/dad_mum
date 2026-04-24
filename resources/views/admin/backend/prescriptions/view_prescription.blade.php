@extends('admin.admin_master')
@section('admin')

@include('admin.backend.partials.colorful-listing-styles')

<div class="content listing-page" style="--listing-primary: #8c57d1; --listing-secondary: #ec8290; --listing-soft: rgba(140, 87, 209, 0.14);">

    <div class="container-xxl">

        <div class="listing-hero">
            <div class="d-flex align-items-lg-center justify-content-between gap-3 flex-lg-row flex-column">
                <div>
                    <span class="listing-hero__eyebrow">Prescription Details</span>
                    <h4 class="listing-hero__title">Prescription #{{ $prescription->id }}</h4>
                    <p class="listing-hero__subtitle mb-0">Review the patient, drug, quantity, and note attached to this prescription record.</p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('all.prescriptions') }}" class="btn listing-add-btn">Back to Prescriptions</a>
                    <a href="{{ route('edit.prescription', $prescription->id) }}" class="btn listing-add-btn">Edit Prescription</a>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--pink">
                    <div class="card-body">
                        <span class="listing-stat-label">Patient</span>
                        <span class="listing-stat-value">{{ $prescription->patient?->name ?? 'N/A' }}</span>
                        <span class="listing-stat-hint">Linked patient record</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--green">
                    <div class="card-body">
                        <span class="listing-stat-label">Drug</span>
                        <span class="listing-stat-value">{{ $prescription->drug?->name ?? 'N/A' }}</span>
                        <span class="listing-stat-hint">Selected medication</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--amber">
                    <div class="card-body">
                        <span class="listing-stat-label">Quantity</span>
                        <span class="listing-stat-value">{{ number_format($prescription->quantity) }}</span>
                        <span class="listing-stat-hint">Units served for this prescription</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--blue">
                    <div class="card-body">
                        <span class="listing-stat-label">Created</span>
                        <span class="listing-stat-value">{{ optional($prescription->created_at)->format('d M') ?? 'N/A' }}</span>
                        <span class="listing-stat-hint">{{ optional($prescription->created_at)->format('Y, h:i A') ?? 'No timestamp' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-6">
                <div class="card listing-panel">
                    <div class="card-header">
                        <div class="listing-panel-title">Prescription Summary</div>
                        <div class="listing-panel-text">Main details saved with this prescription.</div>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <span class="d-block text-muted small">Prescription ID</span>
                            <span class="fw-semibold">#{{ $prescription->id }}</span>
                        </div>
                        <div class="mb-3">
                            <span class="d-block text-muted small">Patient</span>
                            <span class="fw-semibold">{{ $prescription->patient?->name ?? 'Patient #' . $prescription->patient_id }}</span>
                        </div>
                        <div class="mb-3">
                            <span class="d-block text-muted small">Drug</span>
                            <span class="fw-semibold">{{ $prescription->drug?->name ?? 'Drug #' . $prescription->drug_id }}</span>
                        </div>
                        <div class="mb-3">
                            <span class="d-block text-muted small">Quantity</span>
                            <span class="fw-semibold">{{ number_format($prescription->quantity) }}</span>
                        </div>
                        <div class="mb-0">
                            <span class="d-block text-muted small">Note</span>
                            <span class="fw-semibold">{{ $prescription->note ?: 'No note added' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="card listing-panel">
                    <div class="card-header">
                        <div class="listing-panel-title">Related Records</div>
                        <div class="listing-panel-text">Quick reference for the linked patient and drug information.</div>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <span class="d-block text-muted small">Patient Code</span>
                            <span class="fw-semibold">{{ $prescription->patient?->patient_code ?? 'N/A' }}</span>
                        </div>
                        <div class="mb-3">
                            <span class="d-block text-muted small">Patient Phone</span>
                            <span class="fw-semibold">{{ $prescription->patient?->phone ?? 'N/A' }}</span>
                        </div>
                        <div class="mb-3">
                            <span class="d-block text-muted small">Current Drug Stock</span>
                            <span class="fw-semibold">{{ $prescription->drug?->stock ?? 'N/A' }}</span>
                        </div>
                        <div class="mb-3">
                            <span class="d-block text-muted small">Drug Price</span>
                            <span class="fw-semibold">{{ filled($prescription->drug?->price) ? number_format((float) $prescription->drug->price, 2) : 'N/A' }}</span>
                        </div>
                        <div class="mb-0 d-flex flex-wrap gap-2">
                            @if ($prescription->patient)
                                <a href="{{ route('view.patient', $prescription->patient->id) }}" class="btn btn-info btn-sm">View Patient</a>
                            @endif
                            @if ($prescription->drug)
                                <a href="{{ route('edit.drug', $prescription->drug->id) }}" class="btn btn-success btn-sm">Edit Drug</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
