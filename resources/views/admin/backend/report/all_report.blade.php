@extends('admin.admin_master')
@section('admin')

<div class = 'page-content m-2'>
    <div class='container'>
        <div class='row'>
            <div class='col-12'>
                <div class='card'>
                    <div class='card-body'>
                        <h4 class='card-title'>All Reports</h4>
                        <div class='d-flex flex-column flex-md-row gap-3'>
                            <a href="{{ route('reports.purchases') }}" class='btn btn-primary'>Purchase Report</a>
                            <a href="{{ route('reports.prescriptions') }}" class='btn btn-secondary'>Prescription Report</a>
                        </div>
                    </div>
                </div>
            </div>
    </div>
</div>






@endsection
