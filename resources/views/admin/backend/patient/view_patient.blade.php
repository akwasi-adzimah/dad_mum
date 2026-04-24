@extends('admin.admin_master')
@section('admin')

@include('admin.backend.partials.colorful-listing-styles')

@php
    $totalPrescriptions = $prescriptions->count();
    $totalUnits = $prescriptions->sum('quantity');
@endphp

<div class="content listing-page" style="--listing-primary: #537aef; --listing-secondary: #29aa85; --listing-soft: rgba(83, 122, 239, 0.14);">

    <div class="container-xxl">

        <div class="listing-hero">
            <div class="d-flex align-items-lg-center justify-content-between gap-3 flex-lg-row flex-column">
                <div>
                    <span class="listing-hero__eyebrow">Patient Details</span>
                    <h4 class="listing-hero__title">{{ $patient->name }}</h4>
                    <p class="listing-hero__subtitle mb-0">Review this patient profile and the prescription history linked to the record.</p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('all.patients') }}" class="btn listing-add-btn">Back to Patients</a>
                    <a href="{{ route('edit.patient', $patient->id) }}" class="btn listing-add-btn">Edit Patient</a>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--blue">
                    <div class="card-body">
                        <span class="listing-stat-label">Patient Code</span>
                        <span class="listing-stat-value">{{ $patient->patient_code }}</span>
                        <span class="listing-stat-hint">Primary patient identifier</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--pink">
                    <div class="card-body">
                        <span class="listing-stat-label">Gender</span>
                        <span class="listing-stat-value">{{ $patient->gender ?: 'N/A' }}</span>
                        <span class="listing-stat-hint">Recorded demographic value</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--green">
                    <div class="card-body">
                        <span class="listing-stat-label">Prescriptions</span>
                        <span class="listing-stat-value">{{ number_format($totalPrescriptions) }}</span>
                        <span class="listing-stat-hint">Prescription records for this patient</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--amber">
                    <div class="card-body">
                        <span class="listing-stat-label">Units Served</span>
                        <span class="listing-stat-value">{{ number_format($totalUnits) }}</span>
                        <span class="listing-stat-hint">Total quantity prescribed so far</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-4">
                <div class="card listing-panel">
                    <div class="card-header">
                        <div class="listing-panel-title">Patient Summary</div>
                        <div class="listing-panel-text">Core record details for this patient.</div>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <span class="d-block text-muted small">Email</span>
                            <span class="fw-semibold">{{ $patient->email ?: 'N/A' }}</span>
                        </div>
                        <div class="mb-3">
                            <span class="d-block text-muted small">Phone</span>
                            <span class="fw-semibold">{{ $patient->phone ?: 'N/A' }}</span>
                        </div>
                        <div class="mb-3">
                            <span class="d-block text-muted small">Date of Birth</span>
                            <span class="fw-semibold">{{ $patient->date_of_birth ?: 'N/A' }}</span>
                        </div>
                        <div class="mb-3">
                            <span class="d-block text-muted small">Hospital</span>
                            <span class="fw-semibold">{{ $patient->hospital_id ?: 'N/A' }}</span>
                        </div>
                        <div class="mb-0">
                            <span class="d-block text-muted small">Address</span>
                            <span class="fw-semibold">{{ $patient->address ?: 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="card listing-panel">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <div class="listing-panel-title">Prescription History</div>
                            <div class="listing-panel-text">Recent prescriptions linked to this patient.</div>
                        </div>
                        <span class="listing-badge listing-badge--blue">{{ number_format($totalPrescriptions) }} records</span>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle table-bordered listing-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Drug</th>
                                        <th>Quantity</th>
                                        <th>Note</th>
                                        <th>Created</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($prescriptions as $prescription)
                                        <tr>
                                            <td><span class="listing-badge listing-badge--blue">#{{ $prescription->id }}</span></td>
                                            <td class="fw-semibold">{{ $prescription->drug?->name ?? 'Drug #' . $prescription->drug_id }}</td>
                                            <td><span class="listing-badge listing-badge--amber">{{ number_format($prescription->quantity) }}</span></td>
                                            <td class="listing-muted">{{ $prescription->note ?: 'No note added' }}</td>
                                            <td>{{ optional($prescription->created_at)->format('d M Y, h:i A') ?? 'N/A' }}</td>
                                            <td>
                                                <a href="{{ route('view.prescription', $prescription->id) }}" class="btn btn-info btn-sm">View</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No prescriptions recorded for this patient.</td>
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
