@extends('admin.layouts.master')

@section('content')

<div class="container-fluid">
    <div class="row bg-title">
        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
            <h4 class="page-title">Dashboard</h4> </div>
            <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
                <a href="{{ route('logout') }}"
                                   onclick="event.preventDefault();
                                                 document.getElementById('logout-form').submit();" class="btn btn-danger pull-right m-l-20 hidden-xs hidden-sm waves-effect waves-light">Log Out
                                             </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
                <ol class="breadcrumb">
                    <li><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
                </ol>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4 col-sm-6 col-xs-12">
                <div class="white-box analytics-info">
                    <h3 class="box-title">Total Airports</h3>
                    <ul class="list-inline two-part">
                        <li>
                            <div id="sparklinedash"></div>
                        </li>
                        <li class="text-right"><i class="ti-arrow-up text-success"></i> <span class="counter text-success">{{ \App\Models\Airport::where('cruise', 0)->count(); }}</span></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 col-xs-12">
                <div class="white-box analytics-info">
                    <h3 class="box-title">Total Cruise Port</h3>
                    <ul class="list-inline two-part">
                        <li>
                            <div id="sparklinedash2"></div>
                        </li>
                        <li class="text-right"><i class="ti-arrow-up text-info"></i> <span class="counter text-info">{{ \App\Models\Airport::where('cruise', 1)->count(); }}</span></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 col-xs-12">
                <div class="white-box analytics-info">
                    <h3 class="box-title">Total Reservations</h3>
                    <ul class="list-inline two-part">
                        <li>
                            <div id="sparklinedash3"></div>
                        </li>
                        <li class="text-right"><i class="ti-arrow-up text-purple"></i> <span class="counter text-purple">{{ $res_count }}</span></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 col-xs-12">
                <div class="white-box analytics-info">
                    <h3 class="box-title">Today Bookings</h3>
                    <ul class="list-inline two-part">
                        <li>
                            <div id="sparklinedash4"></div>
                        </li>
                        <li class="text-right"><i class="ti-arrow-up text-info"></i> <span class="counter text-info">{{ $today_count }}</span></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 col-xs-12">
                <div class="white-box analytics-info">
                    <h3 class="box-title">Reservation Lab Locations</h3>
                    <ul class="list-inline two-part">
                        <li>
                            <div id="sparklinedash5"></div>
                        </li>
                        <li class="text-right"><i class="ti-arrow-up text-info"></i> <span class="counter text-info">{{ $loc_count }}</span></li>
                    </ul>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="col-sm-12">
                <div class="white-box">
                    <h3 class="box-title">Recent Reservation <a href="{{ url('admin/reservations') }}" class="btn btn-sm btn-primary">View All</a></h3>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Username</th>
                                    <th>Reservation #</th>
                                    <th>Booking Type</th>
                                    <th>Transaction ID</th>
                                    <th>Status</th>
                                    <th>Booking Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reservations as $r)
                               <tr>
                                    <td>{{ $r->id }}</td>
                                    <td>
                                        @if(!empty($r->user))
                                        {{ $r->user->first_name." ".$r->user->last_name }}
                                        @else
                                        Guest
                                        @endif
                                    </td>
                                    <td>
                                        @if($r->api_data)
                                            <a href="{{ route('reservation.manage',base64_encode($r->reservation_number)) }}">{{ $r->reservation_number }}</a>
                                        @else
                                            <a href="{{ route('reservation.manage-parking',base64_encode($r->reservation_number)) }}">{{ $r->reservation_number }}</a>
                                        @endif
                                    </td>
                                    <td>{{ $r->type }}</td>
                                    <td>{{ $r->transaction_id }}</td>
                                    @php
                                    $badge="";
                                    if($r->status === "failed"){
                                        $badge="badge-danger";
                                    }
                                    elseif($r->status === "confirmed") {
                                        $badge="badge-success";
                                    }
                                    else if($r->status === "cancelled"){
                                        $badge="badge-warning";
                                    }
                                        
                                    @endphp

                                    <td><span class="badge {{ $badge }}">
                                        {{ Str::title($r->status) }}
                                    </span></td>
                                    <td> {{ \Carbon\Carbon::parse($r->created_at)->format('M d Y') }}</td>
                                    
                                    {{-- <td>
                                        <a href="edit-article.php?article_id=">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="ActionFunction.php?article_id=&action=2">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </td> --}}
                                </tr>
                                @endforeach
                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->
</div>
@endsection