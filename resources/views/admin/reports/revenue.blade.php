@extends('admin.layouts.master')

@section('content')
<div class="container-fluid">
        <div class="row bg-title">
            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                <h4 class="page-title">All Reservation</h4> </div>
            <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
                <a href="{{ url('admin/getlocations') }}" class="btn btn-danger pull-right m-l-20 hidden-xs hidden-sm waves-effect waves-light"><i class="fa fa-refresh"></i> Sync
                </a>
                <ol class="breadcrumb">
                    <li><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
                    <li class="active">Reservation report</li>
                </ol>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        @if(Session::has('msg'))
            <div class="col-md-12">
                <p class="alert alert-success">
                    {{ Session::get('msg') }}
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                </p>
            </div>
        @endif

        <div class="row">
            <div class="col-sm-12">
                <div class="white-box">
                    <div class="card-header">
                        <h3 class="box-title">All Reservations</h3>
                    </div>
                </div>
            </div>
        </div>
</div>
@endsection