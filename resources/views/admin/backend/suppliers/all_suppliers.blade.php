@extends('admin.admin_master')
@section('admin')

@include('admin.backend.partials.colorful-listing-styles')

@php
    $totalSuppliers = $suppliers->count();
    $suppliersWithEmail = $suppliers->filter(fn ($supplier) => filled($supplier->email))->count();
    $suppliersWithPhone = $suppliers->filter(fn ($supplier) => filled($supplier->phone))->count();
    $fullContacts = $suppliers->filter(fn ($supplier) => filled($supplier->email) && filled($supplier->phone))->count();
@endphp

<div class="content listing-page" style="--listing-primary: #12314a; --listing-secondary: #62b7e5; --listing-soft: rgba(98, 183, 229, 0.14);">

    <div class="container-xxl">

        <div class="listing-hero">
            <div class="d-flex align-items-lg-center justify-content-between gap-3 flex-lg-row flex-column">
                <div>
                    <span class="listing-hero__eyebrow">Supplier Network</span>
                    <h4 class="listing-hero__title">All Suppliers</h4>
                    <p class="listing-hero__subtitle mb-0">Keep contact details organized for every supplier supporting the pharmacy workflow.</p>
                </div>

                <a href="{{ route('add.supplier') }}" class="btn listing-add-btn">Add Supplier</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--blue">
                    <div class="card-body">
                        <span class="listing-stat-label">Suppliers</span>
                        <span class="listing-stat-value">{{ number_format($totalSuppliers) }}</span>
                        <span class="listing-stat-hint">Companies and contacts on record</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--green">
                    <div class="card-body">
                        <span class="listing-stat-label">With Phone</span>
                        <span class="listing-stat-value">{{ number_format($suppliersWithPhone) }}</span>
                        <span class="listing-stat-hint">Reachable by phone</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--pink">
                    <div class="card-body">
                        <span class="listing-stat-label">With Email</span>
                        <span class="listing-stat-value">{{ number_format($suppliersWithEmail) }}</span>
                        <span class="listing-stat-hint">Reachable by email</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card listing-stat-card listing-stat-card--amber">
                    <div class="card-body">
                        <span class="listing-stat-label">Full Contact</span>
                        <span class="listing-stat-value">{{ number_format($fullContacts) }}</span>
                        <span class="listing-stat-hint">Both phone and email available</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card listing-panel">

                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <div class="listing-panel-title">Supplier Contacts</div>
                            <div class="listing-panel-text">Manage the names and communication channels tied to procurement.</div>
                        </div>
                        <span class="listing-badge listing-badge--blue">{{ number_format($totalSuppliers) }} contacts</span>
                    </div>

                    <div class="card-body">
                        <table id="datatable" class="table align-middle table-bordered dt-responsive table-responsive nowrap listing-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                    <th>Email</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($suppliers as $item)
                                    <tr>
                                        <td><span class="listing-badge listing-badge--blue">#{{ $item->id }}</span></td>
                                        <td class="fw-semibold">{{ $item->name }}</td>
                                        <td>{{ $item->phone ?: 'N/A' }}</td>
                                        <td class="listing-muted">{{ $item->address ?: 'N/A' }}</td>
                                        <td>
                                            @if ($item->email)
                                                <span class="listing-badge listing-badge--pink">{{ $item->email }}</span>
                                            @else
                                                <span class="listing-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="listing-actions d-flex flex-wrap gap-2">
                                                <a href="{{ route('edit.supplier', $item->id) }}" class="btn btn-success btn-sm">Edit</a>
                                                <form action="{{ route('delete.supplier', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        data-confirm-delete
                                                        data-confirm-title="Delete supplier?"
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
