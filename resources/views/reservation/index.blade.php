@extends('layouts.master')

@section('content')

@include('reservation.partials.change-search')

<!-- START: LISTING AREA-->
<div class="row">
	<div class="container">
		@if( (count($api_locations) > 0 || count($locations) > 0) && !$errors->any() && !Session::has('msg'))
		<!-- START: FILTER AREA -->
		<div class="col-md-3 clear-padding" style="display: none;">
			<div class="filter-head text-center">
				<h4>{{ (count($api_locations) > 0 || count($locations) > 0) }} Result Found Matching Your Search.</h4>
			</div>
			<div class="filter-area">
				<div class="price-filter filter">
					<h5><i class="fa fa-usd"></i> Price</h5>
					<p>
						<label></label>
						<input type="text" id="amount" readonly>
						<input type="hidden" value="{{ Request::get('price') }}" id="price_range">
					</p> 
					<div id="price-range"></div>
				</div>
				
				{{-- <div class="star-filter filter">
					<h5><i class="fa fa-star"></i> Star</h5>
					<ul>
						<li><input type="checkbox"> <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></li>
						<li><input type="checkbox"> <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></li>
						<li><input type="checkbox"> <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></li>
						<li><input type="checkbox"> <i class="fa fa-star"></i><i class="fa fa-star"></i></li>
						<li><input type="checkbox"> <i class="fa fa-star"></i></li>
						<li><input type="checkbox"> <i class="fa fa-star"></i> Any</li>
					</ul>
				</div>
				<div class="facilities-filter filter">
					<h5><i class="fa fa-list"></i> Hotel Facilities</h5>
					<ul>
						<li><input type="checkbox"> <i class="fa fa-wifi"></i> Wifi</li>
						<li><input type="checkbox"> <i class="fa fa-beer"></i> Bar</li>
						<li><input type="checkbox"> <i class="fa fa-cutlery"></i> Restaurant</li>
						<li><input type="checkbox"> <i class="fa fa-coffee"></i> Coffee</li>
						<li><input type="checkbox"> <i class="fa fa-wifi"></i> Wifi</li>
						<li><input type="checkbox"> <i class="fa fa-beer"></i> Bar</li>
					</ul>
				</div> --}}
			</div>
		</div>
		<!-- END: FILTER AREA -->
		
		<!-- START: INDIVIDUAL LISTING AREA -->
		<div class="col-md-10 hotel-listing">
			
			<!-- START: SORT AREA 
				<div class="sort-area col-sm-10">
					<div class="col-md-3 col-sm-3 col-xs-6 sort">
						<select class="selectpicker">
							<option>Price</option>
							<option> Low to High</option>
							<option> High to Low</option>
						</select>
					</div>
					<div class="col-md-3 col-sm-3 col-xs-6 sort">
						<select class="selectpicker">
							<option>Star Rating</option>
							<option> Low to High</option>
							<option> High to Low</option>
						</select>
					</div>
					<div class="col-md-3 col-sm-3 col-xs-6 sort">
						<select class="selectpicker">
							<option>User Rating</option>
							<option> Low to High</option>
							<option> High to Low</option>
						</select>
					</div>
					<div class="col-md-3 col-sm-3 col-xs-6 sort">
						<select class="selectpicker">
							<option>Name</option>
							<option> Ascending</option>
							<option> Descending</option>
						</select>
					</div>
				</div>
				END: SORT AREA -->
				
				<!-- <div class="clearfix visible-xs-block"></div>
					<div class="col-sm-2 view-switcher">
						<div class="pull-right">
							<a class="switchgrid" title="Grid View">
								<i class="fa fa-th-large"></i>
							</a>
							<a class="switchlist active" title="List View">
								<i class="fa fa-list"></i>
							</a>
						</div>
					</div> -->
					
					<div class="clearfix"></div>
					<!-- START: Location LIST VIEW -->
					<div class="switchable col-md-12 clear-padding">
						@if(!isset($_GET['type']) || Request::get('type')=='parking')
						<h1 style="margin-top: 50px; margin-left: 20px; font-size: 30px;">Parking at {{ $airport->name }}</h1><hr>
						@endif
						
						@include('reservation.partials.location-list', ['request'=>Request::all()])
						
					</div>
					<!-- END: Location LIST VIEW -->
					
					<div class="clearfix"></div>
					<!-- START: PAGINATION -->
					<div class="bottom-pagination">
						{{-- <nav class="pull-right">
							<ul class="pagination pagination-lg">
								<li><a href="#" aria-label="Previous"><span aria-hidden="true">&laquo;</span></a></li>
								<li class="active"><a href="#">1 <span class="sr-only">(current)</span></a></li>
								<li><a href="#">2 <span class="sr-only">(current)</span></a></li>
								<li><a href="#">3 <span class="sr-only">(current)</span></a></li>
								<li><a href="#">4 <span class="sr-only">(current)</span></a></li>
								<li><a href="#">5 <span class="sr-only">(current)</span></a></li>
								<li><a href="#">6 <span class="sr-only">(current)</span></a></li>
								<li><a href="#" aria-label="Previous"><span aria-hidden="true">&#187;</span></a></li>
							</ul>
						</nav> --}}
					</div>
					<!-- END: PAGINATION -->
				</div>
				<!-- END: INDIVIDUAL LISTING AREA -->
				@elseif($errors->any() || Session::has('msg'))
					<div class="col-md-12">
					<div class="hotel-list-view">
						<h3 class="text-center text-blue"><b>No result found<b></h3>
							<div class="text-center text-danger">{{ Session::get('msg')[1] }}</div>
						</div>
						<br>
					</div>
				@else
					<div class="col-md-12">
						<div class="hotel-list-view">
							<h3 class="text-center text-blue"><b>SOLD OUT<b></h3>
								<p class="text-center">Please change the dates to see the different results</p>
							</div>
							<br>
						</div>
				@endif
					</div>
				</div>
				<!-- END: LISTING AREA -->
				@include('modals.date-modal')
				@include('modals.review-modal')
				
			</div>
			
			@endsection
			
			@include('reservation.partials.script')