@extends('admin.layouts.master')

@section('content')

<div class="container-fluid">
	<div class="row bg-title">
		<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
			<h4 class="page-title">All Customers</h4> </div>
			<div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
				<ol class="breadcrumb">
					<li><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
					<li class="active">Customers</li>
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
					<h3 class="box-title">All Customers</h3>    
					<div class="table-responsive">
						<table class="table">
							<thead>
								<tr>
									<th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Created at</th>
								</tr>
							</thead>
							<tbody>
								@foreach($data as $d)
								<tr>
									<td>{{ $d->id }}</td>
                                    <td>{{ $d->first_name." ".$d->last_name }}</td>
                                    <td>{{ $d->email }}</td>
                                    <td>{{ $d->phone }}</td>
                                    <td>{{ \Carbon\Carbon::parse($d->created_at)->format('M d Y') }}</td>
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