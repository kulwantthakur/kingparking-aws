@extends('admin.layouts.master')

@section('content')
<div class="container-fluid">
        <div class="row bg-title">
            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                <h4 class="page-title">Generate Reservations Report</h4> </div>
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
                        <h3 class="box-title">Generate Reservations Report</h3>
                    </div>
                    <div class="m-0">
                    <form action="{{ route('admin.generate.report') }}" method="POST">
                        @csrf
                        <div class="row">
                            <!-- From Date -->
                            <div class="col-md-6 mt-3" style="margin-top:20px;">
                                <label for="fromDate" class="form-label">From Date</label>
                                <input type="date" class="form-control" id="fromDate" name="from_date">
                            </div>
                            <!-- To Date -->
                            <div class="col-md-6 mt-3" style="margin-top:20px;">
                                <label for="toDate" class="form-label">To Date</label>
                                <input type="date" class="form-control" id="toDate" name="to_date">
                            </div>

                            <!-- Select by Location -->
                            <div class="col-md-6 mt-3" style="margin-top:20px;">
                                <label for="location" class="form-label">Select by Location</label>
                                <select class="form-control" id="location" name="location">
                                    <option value="">Select Location</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->location_id }}">{{ $location->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Select Status -->
                            <div class="col-md-6 mt-3" style="margin-top:20px;">
                                <label for="status" class="form-label">Select Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="completed">Completed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                        </div>
                
                        <!-- Download Button -->
                        <div class="text-end mt-3" style="margin-top:20px;">
                            <button type="submit" class="btn btn-primary">Download</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
</div>
@endsection