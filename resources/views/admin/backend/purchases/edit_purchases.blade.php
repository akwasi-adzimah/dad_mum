@extends('admin.admin_master')
@section('admin')

@include('admin.backend.purchases._form', [
    'action' => route('update.purchase', $purchase->id),
    'title' => 'Edit Purchase',
    'submitLabel' => 'Update Purchase',
    'purchase' => $purchase,
])

@endsection
