@extends('admin.layouts.master')

@section("style")
<style>
    .card-header{
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
</style>
@endsection
@section('content')

<div class="container-fluid">
	<div class="row bg-title">
		<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
			<h4 class="page-title">All Locations</h4> </div>
           
			<div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
{{--				<a href="{{ url('admin/getlocations') }}" class="btn btn-danger pull-right m-l-20 hidden-xs hidden-sm waves-effect waves-light"><i class="fa fa-refresh"></i> Sync--}}
{{--				</a>--}}
				<ol class="breadcrumb">
					<li><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
					<li class="active">All Locations</li>
				</ol>
			</div>
			<!-- /.col-lg-12 -->
		</div>

		<div class="row">
			<div class="col-sm-12">
				<div class="white-box">
                    <div class="card-header">
					    <h3 class="box-title">All Locations</h3>    
                        <a class="btn btn-danger" href="{{route("admin.locations.create")}}">
                            Create Location
                        </a>
                    </div>
					<div class="table-responsive">
						@if(Session::has('success'))
							<div class="col-md-12">
								<p class="alert alert-success">
									{{ Session::get('success') }}
									<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
								</p>
							</div>
						@endif
						<table id="myTable" class="table">
							<thead>
								<tr>
									<th>#</th>
									<th>Name</th>
									<th>Airport</th>
									<th>Price</th>
									<th>City</th>
									<th>Api</th>
									<th>Sold Out</th>
									<th>Country</th>
									{{-- <th>Cruise</th>--}}
									<th>Action</th> 
								</tr>
							</thead>
							<tbody>
								@foreach($data as $d)
								<tr>
									<td>{{ $d->id }}</td>
									<td>{{ $d->display_name }}</td>
									<td>{{ isset($d->airport) ? $d->airport->name : '' }}</td>
									<td>@if($d->price) {{ $d->price }} @else {{ "-" }} @endif</td>
									<td>{{ $d->city }}</td>
									<td>{{ $d->api_location == 1 ? "Yes":"No" }}</td>
									<td>
										<select onchange="soldOut({{ $d->id }})">
											<option @if($d->sold_out==0) selected @endif>No</option>
											<option @if($d->sold_out==1) selected @endif>Yes</option>
										</select>
									</td>
									<td>{{ $d->country }}</td>
									<td>
{{--										@if($d->api_location==1)--}}
{{--											<span>-</span>--}}
{{--										@else--}}
										<a href="{{ route('admin.locations.edit', ['location'=>$d->id]) }}"><i class="fa fa-edit"></i></a>
{{--										@endif--}}
										{{-- <a href="#"><i class="fa fa-trash"></i></a> --}}
									</td>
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
	<script>
		function soldOut(id) {
			let url="{{ route('admin.updateSoldOut', 0) }}";
			window.location.href=url.replace("0", id);
		}

		$(document).ready(function(){ 
			DataTable('#myTable');
		 });
	</script>

	@endsection