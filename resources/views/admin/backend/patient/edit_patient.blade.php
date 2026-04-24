@extends('admin.admin_master')
@section('admin')

@include('admin.backend.partials.colorful-form-styles')

@php
    $selectedGender = old('gender', $patient->gender);
    $statusLabel = $errors->any() ? 'Check form' : 'Editing';
@endphp

<div class="content entry-page" style="--entry-primary: #537aef; --entry-secondary: #29aa85; --entry-primary-rgb: 83, 122, 239; --entry-soft: rgba(83, 122, 239, 0.14);">

    <div class="container-xxl">

        <div class="entry-hero">
            <div class="d-flex align-items-lg-center justify-content-between gap-3 flex-lg-row flex-column">
                <div>
                    <span class="entry-hero__eyebrow">Patient Update</span>
                    <h4 class="entry-hero__title">Edit Patient</h4>
                    <p class="entry-hero__subtitle">Update registration, contact, hospital, and date of birth details without losing the patient history already attached to this record.</p>
                </div>

                <a href="{{ route('all.patients') }}" class="btn entry-link-btn">View Patients</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl-4">
                <div class="card entry-mini-card entry-mini-card--blue">
                    <div class="card-body">
                        <span class="entry-mini-label">Patient Code</span>
                        <span class="entry-mini-value">{{ $patient->patient_code }}</span>
                        <span class="entry-mini-hint">Current record identifier</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card entry-mini-card entry-mini-card--green">
                    <div class="card-body">
                        <span class="entry-mini-label">Hospital</span>
                        <span class="entry-mini-value">{{ $patient->hospital_id ?: 'N/A' }}</span>
                        <span class="entry-mini-hint">Current care reference</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card entry-mini-card entry-mini-card--amber">
                    <div class="card-body">
                        <span class="entry-mini-label">Status</span>
                        <span class="entry-mini-value">{{ $statusLabel }}</span>
                        <span class="entry-mini-hint">{{ $errors->any() ? $errors->count() . ' field(s) need attention' : 'Changes are ready to save' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card entry-panel">
                    <div class="card-header">
                        <div class="entry-panel-title">Patient Edit Form</div>
                        <div class="entry-panel-text">Adjust the patient profile carefully so future searches and prescriptions still match the right person.</div>
                    </div>

                    <div class="card-body">
                        <div class="entry-callout mb-4">
                            <strong>Tip:</strong> keep the patient code and hospital reference stable unless the underlying record really changed.
                        </div>

                        <form action="{{ route('update.patient', $patient->id) }}" method="POST" class="row g-3 entry-form">
                            @csrf

                            @if ($errors->any())
                                <div class="col-12">
                                    <div class="alert alert-danger mb-0">
                                        Please fix the highlighted fields and submit again.
                                    </div>
                                </div>
                            @endif

                            <div class="col-md-6">
                                <label for="patient_code" class="form-label">Patient Code</label>
                                <input type="text" class="form-control @error('patient_code') is-invalid @enderror" id="patient_code" name="patient_code" placeholder="Patient Code" value="{{ old('patient_code', $patient->patient_code) }}" required>
                                @error('patient_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Name" value="{{ old('name', $patient->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <div class="input-group">
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $patient->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="address" class="form-label">Address</label>
                                <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $patient->address) }}" required>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="gender" class="form-label">Gender</label>
                                <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                                    <option value="" disabled {{ $selectedGender ? '' : 'selected' }}>Choose...</option>
                                    <option value="Male" @selected($selectedGender === 'Male')>Male</option>
                                    <option value="Female" @selected($selectedGender === 'Female')>Female</option>
                                </select>
                                @error('gender')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $patient->phone) }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="hospital" class="form-label">Hospital</label>
                                <input type="text" class="form-control @error('hospital_id') is-invalid @enderror" id="hospital" name="hospital_id" value="{{ old('hospital_id', $patient->hospital_id) }}" required>
                                @error('hospital_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="date_of_birth" class="form-label">Date of Birth</label>
                                <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $patient->date_of_birth) }}" required>
                                @error('date_of_birth')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <div class="entry-action-row">
                                    <a href="{{ route('all.patients') }}" class="btn entry-secondary-btn">View Patients</a>
                                    <button class="btn entry-submit-btn" type="submit">Update Patient</button>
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
