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
					<div class="table-responsive">
						 <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Username</th>
                                    <th>Reservation #</th>
                                    {{-- <th>Booking Type</th> --}}
                                    <th>Transaction ID</th>
                                    <th>Check in</th>
                                    <th>Check out</th>
                                    <th>Status</th>
                                    <th>Booking Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $r)
                               <tr>
                                    <td>{{ $r->id }}</td>
                                    <td>
                                        @if(!empty($r->user))
                                        {{ $r->user->first_name." ".$r->user->last_name }}
                                        @else
                                        Guest
                                        @endif
                                    </td>
                                    <td><a href="#">{{ $r->reservation_number }}</a></td>
                                    {{-- <td>{{ $r->type }}</td> --}}
                                    <td>{{ $r->transaction_id }}</td>
                                    <td>{{ Helpers::getStringDate($r->check_in) }}</td>
                                    <td>{{ Helpers::getStringDate($r->check_out) }}</td>
                                    @php 
                                    $status="";
                                    $badge="";

                                    if(empty($r->transaction_id)){ 
                                        $status="Failed";
                                        $badge="badge-danger";
                                    }
                                    elseif($r->status==true && !is_null($r->transaction_id)) {
                                        $status="Confirmed";
                                        $badge="badge-success";
                                    }
                                    else{
                                        $status="Cancelled";
                                        $badge="badge-warning";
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
                            </tbody>
                    </table>
					</div>
				</div>
			</div>
		</div>
		<!-- /.row -->
	</div>

	@endsection