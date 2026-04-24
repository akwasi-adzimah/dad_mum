@extends('admin.admin_master')
@section('admin')

@include('admin.backend.partials.colorful-listing-styles')

@php
    $totalPrescriptions = $prescriptions->count();
    $totalUnits = $prescriptions->sum('quantity');
    $patientsServed = $prescriptions->pluck('patient_id')->filter()->unique()->count();
    $drugsDispensed = $prescriptions->pluck('drug_id')->filter()->unique()->count();
@endphp

<div class="content listing-page" style="--listing-primary: #8c57d1; --listing-secondary: #ec8290; --listing-soft: rgba(140, 87, 209, 0.14);">

    <div class="container-xxl">

        <div class="listing-hero">
            <div class="d-flex align-items-lg-center justify-content-between gap-3 flex-lg-row flex-column">
                <div>
                    <span class="listing-hero__eyebrow">Dispensing Desk</span>
                    <h4 class="listing-hero__title">All Prescriptions</h4>
                    <p class="listing-hero__subtitle mb-0">Monitor issued prescriptions, dispensed quantities, and patient medication history.</p>
                </div>

                <a href="{{ route('add.prescription') }}" class="btn listing-add-btn">Add Prescription</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--pink">
                    <div class="card-body">
                        <span class="listing-stat-label">Prescriptions</span>
                        <span class="listing-stat-value">{{ number_format($totalPrescriptions) }}</span>
                        <span class="listing-stat-hint">Total records issued</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--amber">
                    <div class="card-body">
                        <span class="listing-stat-label">Units Dispensed</span>
                        <span class="listing-stat-value">{{ number_format($totalUnits) }}</span>
                        <span class="listing-stat-hint">Combined quantity served</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--blue">
                    <div class="card-body">
                        <span class="listing-stat-label">Patients Served</span>
                        <span class="listing-stat-value">{{ number_format($patientsServed) }}</span>
                        <span class="listing-stat-hint">Unique patients in this list</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--green">
                    <div class="card-body">
                        <span class="listing-stat-label">Drugs Used</span>
                        <span class="listing-stat-value">{{ number_format($drugsDispensed) }}</span>
                        <span class="listing-stat-hint">Different drugs prescribed</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card listing-panel">

                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <div class="listing-panel-title">Prescription Log</div>
                            <div class="listing-panel-text">Quick access to patient, drug, and quantity details.</div>
                        </div>
                        <span class="listing-badge listing-badge--pink">{{ number_format($totalPrescriptions) }} records</span>
                    </div>

                    <div class="card-body">
                        <table id="datatable" class="table align-middle table-bordered dt-responsive table-responsive nowrap listing-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Patient</th>
                                    <th>Drug</th>
                                    <th>Quantity</th>
                                    <th>Note</th>
                                    <th>Created</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($prescriptions as $item)
                                    <tr>
                                        <td><span class="listing-badge listing-badge--pink">#{{ $item->id }}</span></td>
                                        <td class="fw-semibold">{{ $item->patient?->name ?? 'Patient #' . $item->patient_id }}</td>
                                        <td><span class="listing-badge listing-badge--green">{{ $item->drug?->name ?? 'Drug #' . $item->drug_id }}</span></td>
                                        <td><span class="listing-badge listing-badge--amber">{{ number_format($item->quantity) }}</span></td>
                                        <td class="listing-muted">{{ $item->note ?: 'No note added' }}</td>
                                        <td>{{ optional($item->created_at)->format('d M Y, h:i A') ?? 'N/A' }}</td>
                                        <td>
                                            <div class="listing-actions d-flex flex-wrap gap-2">
                                                <a href="{{ route('view.prescription', $item->id) }}" class="btn btn-info btn-sm">View</a>
                                                <a href="{{ route('edit.prescription', $item->id) }}" class="btn btn-success btn-sm">Edit</a>
                                                <form action="{{ route('delete.prescription', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        data-confirm-delete
                                                        data-confirm-title="Delete prescription?"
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
