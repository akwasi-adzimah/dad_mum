@extends('admin.admin_master')
@section('admin')

@include('admin.backend.purchases._form', [
    'action' => route('store.purchase'),
    'title' => 'Add Purchase',
    'submitLabel' => 'Add Purchase',
])

@endsection
