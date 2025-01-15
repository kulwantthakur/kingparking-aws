@extends('admin.layouts.master')

@section('content')

<div class="container-fluid">
	<div class="row bg-title">
		<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
			<h4 class="page-title">All Reservations</h4> </div>
			<div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
				<ol class="breadcrumb">
					<li><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
					<li class="active">Reservations</li>
				</ol>
			</div>
			<!-- /.col-lg-12 -->
		</div>

		{{-- <div class="col-md-12">
			<p class="alert alert-success">
				<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
			</p>
		</div> --}}
		

		<div class="row">
			<div class="col-sm-12">
				<div class="white-box">
					<h3 class="box-title">All Reservations</h3>    
                    
                    @include('admin.reservation.search-filter')

					<div class="table-responsive">
						 <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Username</th>
                                    {{-- <th>Location</th> --}}
                                    <th>Reservation #</th>
                                    {{-- <th>Booking Type</th> --}}
                                    <th>Transaction ID</th>
                                    <th>Check in</th>
                                    <th>Check out</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th>Created at</th>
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
                                    {{-- <td>{{  $r->location->name }}</td> --}}
                                    <td>
                                        @if($r->api_data)
                                            <a href="{{ route('reservation.manage',base64_encode($r->reservation_number)) }}">{{ $r->reservation_number }}</a>
                                        @else
                                            <a href="{{ route('reservation.manage-parking',base64_encode($r->reservation_number)) }}">{{ $r->reservation_number }}</a>
                                        @endif
                                    </td>
                                    {{-- <td>{{ $r->type }}</td> --}}
                                    <td>{{ $r->transaction_id }}</td>
                                    <td>{{ Helpers::getStringDate($r->check_in) }}</td>
                                    <td>{{ Helpers::getStringDate($r->check_out) }}</td>
                                    <td>{{ '$'.$r->total_price }}</td>
                                    @php 
                                    $status="";
                                    $badge="";

                                    if(empty($r->transaction_id)){ 
                                        $status="Failed";
                                        $badge="badge-warning";
                                    }
                                    elseif($r->status==true && !is_null($r->transaction_id)) {
                                        $status="Confirmed";
                                        $badge="badge-success";
                                    }
                                    else{
                                        $status="Cancelled";
                                        $badge="badge-danger";
                                    }
                                        
                                    @endphp

                                    <td><span class="badge {{ $badge }}">
                                        {{ $status }}
                                        </span>
                                    </td>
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
                                <tfoot>
                                    <tr>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th>{{ 
                                        "Total: $".$reservations
                                        ->where('status', '==', '1')
                                        ->where('paid_usd', '>', 0)
                                        ->sum('total_price') 
                                        }}</th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </tbody>
                    </table>
                    {{ $reservations->render("pagination::default") }}
					</div>
				</div>
			</div>
		</div>
        
		<!-- /.row -->
	</div>

	@endsection
