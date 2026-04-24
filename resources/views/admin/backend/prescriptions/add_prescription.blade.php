@extends('admin.admin_master')
@section('admin')

@include('admin.backend.partials.colorful-form-styles')

@php
    $availablePatients = $patients->count();
    $availableDrugs = $drugs->count();
    $statusLabel = $patients->isEmpty() || $drugs->isEmpty() ? 'Blocked' : 'Ready';
@endphp

<div class="content entry-page" style="--entry-primary: #8c57d1; --entry-secondary: #ec8290; --entry-primary-rgb: 140, 87, 209; --entry-soft: rgba(140, 87, 209, 0.14);">

    <div class="container-xxl">

        <div class="entry-hero">
            <div class="d-flex align-items-lg-center justify-content-between gap-3 flex-lg-row flex-column">
                <div>
                    <span class="entry-hero__eyebrow">Dispensing Entry</span>
                    <h4 class="entry-hero__title">Add Prescription</h4>
                    <p class="entry-hero__subtitle">Select the patient, choose the drug, and record the quantity to serve while keeping inventory accurate.</p>
                </div>

                <a href="{{ route('all.prescriptions') }}" class="btn entry-link-btn">View Prescriptions</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl-4">
                <div class="card entry-mini-card entry-mini-card--blue">
                    <div class="card-body">
                        <span class="entry-mini-label">Patients</span>
                        <span class="entry-mini-value">{{ number_format($availablePatients) }}</span>
                        <span class="entry-mini-hint">Available for quick search</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card entry-mini-card entry-mini-card--green">
                    <div class="card-body">
                        <span class="entry-mini-label">Drugs</span>
                        <span class="entry-mini-value">{{ number_format($availableDrugs) }}</span>
                        <span class="entry-mini-hint">Available for dispensing</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card entry-mini-card entry-mini-card--amber">
                    <div class="card-body">
                        <span class="entry-mini-label">Status</span>
                        <span class="entry-mini-value">{{ $statusLabel }}</span>
                        <span class="entry-mini-hint">{{ $statusLabel === 'Ready' ? 'Stock will update automatically' : 'Add missing records first' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card entry-panel">
                    <div class="card-header">
                        <div class="entry-panel-title">Prescription Form</div>
                        <div class="entry-panel-text">Choose the patient and drug carefully. The served quantity reduces drug stock automatically.</div>
                    </div>

                    <div class="card-body">
                        <div class="entry-callout mb-4">
                            <strong>Inventory note:</strong> when this prescription is saved, the selected drug quantity is deducted from current stock.
                        </div>

                        <form action="{{ route('store.prescription') }}" method="POST" class="row g-3 entry-form">
                            @csrf

                            @if ($errors->any())
                                <div class="col-12">
                                    <div class="alert alert-danger mb-0">
                                        Please fix the highlighted fields and submit again.
                                    </div>
                                </div>
                            @endif

                            @if ($patients->isEmpty())
                                <div class="col-12">
                                    <div class="alert alert-warning mb-0">
                                        No patients found. <a href="{{ route('add.patient') }}" class="alert-link">Add a patient first</a>.
                                    </div>
                                </div>
                            @endif

                            @if ($drugs->isEmpty())
                                <div class="col-12">
                                    <div class="alert alert-warning mb-0">
                                        No drugs found. <a href="{{ route('add.drug') }}" class="alert-link">Add a drug first</a>.
                                    </div>
                                </div>
                            @endif

                            @include('admin.backend.prescriptions._patient_search', [
                                'selectedPatientId' => null,
                            ])

                            <div class="col-md-6">
                                <label for="drug_id" class="form-label">Drug</label>
                                <select class="form-select @error('drug_id') is-invalid @enderror" id="drug_id" name="drug_id" required>
                                    <option value="">Select Drug</option>
                                    @foreach ($drugs as $drug)
                                        <option value="{{ $drug->id }}" @selected(old('drug_id') == $drug->id)>
                                            {{ $drug->name }} (Stock: {{ $drug->stock }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('drug_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="quantity" class="form-label">Quantity</label>
                                <input type="number" min="1" class="form-control @error('quantity') is-invalid @enderror" id="quantity" name="quantity" placeholder="Quantity" value="{{ old('quantity', 1) }}" required>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="note" class="form-label">Note</label>
                                <textarea class="form-control @error('note') is-invalid @enderror" id="note" name="note" rows="4" placeholder="Optional note for this prescription">{{ old('note') }}</textarea>
                                @error('note')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <div class="entry-action-row">
                                    <a href="{{ route('all.prescriptions') }}" class="btn entry-secondary-btn">View Prescriptions</a>
                                    <button class="btn entry-submit-btn" type="submit" @disabled($patients->isEmpty() || $drugs->isEmpty())>Add Prescription</button>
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
