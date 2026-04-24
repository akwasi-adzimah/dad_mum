@extends('admin.admin_master')
@section('admin')

@include('admin.backend.partials.colorful-listing-styles')

@php
    $totalPatients = $patients->count();
    $femalePatients = $patients->filter(fn ($patient) => in_array(strtolower((string) $patient->gender), ['female', 'f']))->count();
    $malePatients = $patients->filter(fn ($patient) => in_array(strtolower((string) $patient->gender), ['male', 'm']))->count();
    $hospitalCount = $patients->pluck('hospital_id')->filter()->unique()->count();
@endphp

<div class="content listing-page" style="--listing-primary: #537aef; --listing-secondary: #29aa85; --listing-soft: rgba(83, 122, 239, 0.14);">

    <div class="container-xxl">

        <div class="listing-hero">
            <div class="d-flex align-items-lg-center justify-content-between gap-3 flex-lg-row flex-column">
                <div>
                    <span class="listing-hero__eyebrow">Patient Directory</span>
                    <h4 class="listing-hero__title">All Patients</h4>
                    <p class="listing-hero__subtitle mb-0">Keep registration details, hospital references, and patient contacts easy to scan.</p>
                </div>

                <a href="{{ route('add.patient') }}" class="btn listing-add-btn">Add Patient</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--blue">
                    <div class="card-body">
                        <span class="listing-stat-label">Registered</span>
                        <span class="listing-stat-value">{{ number_format($totalPatients) }}</span>
                        <span class="listing-stat-hint">Total patient records on file</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--pink">
                    <div class="card-body">
                        <span class="listing-stat-label">Female</span>
                        <span class="listing-stat-value">{{ number_format($femalePatients) }}</span>
                        <span class="listing-stat-hint">Patients marked as female</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--green">
                    <div class="card-body">
                        <span class="listing-stat-label">Male</span>
                        <span class="listing-stat-value">{{ number_format($malePatients) }}</span>
                        <span class="listing-stat-hint">Patients marked as male</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--amber">
                    <div class="card-body">
                        <span class="listing-stat-label">Hospitals</span>
                        <span class="listing-stat-value">{{ number_format($hospitalCount) }}</span>
                        <span class="listing-stat-hint">Unique referral hospitals listed</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card listing-panel">

                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <div class="listing-panel-title">Patient Records</div>
                            <div class="listing-panel-text">Review and manage patient information from one table.</div>
                        </div>
                        <span class="listing-badge listing-badge--blue">{{ number_format($totalPatients) }} records</span>
                    </div>

                    <div class="card-body">
                        <table id="datatable" class="table align-middle table-bordered dt-responsive table-responsive nowrap listing-table">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>DoB</th>
                                    <th>Address</th>
                                    <th>Gender</th>
                                    <th>Hospital</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($patients as $item)
                                    @php
                                        $gender = strtolower((string) $item->gender);
                                        $genderBadge = match (true) {
                                            in_array($gender, ['female', 'f']) => 'listing-badge--pink',
                                            in_array($gender, ['male', 'm']) => 'listing-badge--blue',
                                            default => 'listing-badge--green',
                                        };
                                    @endphp
                                    <tr>
                                        <td><span class="listing-badge listing-badge--blue">{{ $item->patient_code }}</span></td>
                                        <td class="fw-semibold">{{ $item->name }}</td>
                                        <td>{{ $item->phone ?: 'N/A' }}</td>
                                        <td>{{ $item->date_of_birth ?: 'N/A' }}</td>
                                        <td class="listing-muted">{{ $item->address ?: 'N/A' }}</td>
                                        <td><span class="listing-badge {{ $genderBadge }}">{{ $item->gender ?: 'Not set' }}</span></td>
                                        <td><span class="listing-badge listing-badge--amber">{{ $item->hospital_id ?: 'N/A' }}</span></td>
                                        <td>
                                            <div class="listing-actions d-flex flex-wrap gap-2">
                                                <a href="{{ route('view.patient', $item->id) }}" class="btn btn-info btn-sm">View</a>
                                                <a href="{{ route('edit.patient', $item->id) }}" class="btn btn-success btn-sm">Edit</a>
                                                <form action="{{ route('delete.patient', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        data-confirm-delete
                                                        data-confirm-title="Delete patient?"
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
