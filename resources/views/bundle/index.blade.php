@extends('layouts.master')

@section('content')

<!-- START: MODIFY SEARCH -->
	<div class="row modify-search modify-flight">
		<div class="container clear-padding">
			<form method="GET" action="{{ url('reservation') }}">
				<input type="hidden" name="cruise" value="{{ Request::get('cruise') }}">
				<input type="hidden" name="type" value="{{ Request::get('type') }}">
				<div class="col-md-3 col-sm-6 col-xs-6">
					<div class="form-gp">
						<label>Departure Airport</label>
	                    <select name="location" class="selectpicker" data-live-search="true">
	                      @foreach($airports as $ap)
	                      <option @if(Request::get('location')==$ap->id) {{ "selected" }} @endif value="{{ $ap->id }}">{{ $ap->name }}</option>
	                      @endforeach
	                    </select>
					</div>
				</div>

				<div class="col-md-3 col-sm-6 col-xs-6">
					<div class="form-gp">
						<label>Check in</label>
	                    <div class="input-group">
	                      <input type="text" name="check_in" autocomplete="off" value="{{ Request::query('check_in') }}" class="form-control @if(Request::query('type')=="parking") check_in @else check_in_hotel @endif" placeholder="DD/MM/YYYY">
	                      <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
	                    </div>
					</div>
				</div>

				<div class="col-md-3 col-sm-6 col-xs-6">
					<div class="form-gp">
						<label>Check out</label>
	                    <div class="input-group">
	                      <input type="text" name="check_out" autocomplete="off" value="{{ Request::query('check_out') }}" class="form-control @if(Request::query('type')=="parking") check_out @else check_out_hotel @endif" placeholder="DD/MM/YYYY">
	                      <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
	                    </div>
					</div>
				</div>

				
				<div class="col-md-1 col-sm-6 col-xs-3">
					<div class="form-gp">
						<label>Spots</label>
						<select class="selectpicker" name="spots">
							@for($i=1; $i<6; $i++)
								<option @if(Request::get('spots')==$i) {{ 'selected' }} @endif value="{{ $i }}">{{ $i }}</option>
							@endfor
						</select>
					</div>
				</div>
				
					<div class="col-md-1 col-sm-6 col-xs-3">
						<div class="form-gp">
							<label>Rooms</label>
							<select class="selectpicker" name="room" id="room">
								@for($i=1; $i<6; $i++)
									<option @if(Request::get('room')==$i) {{ 'selected' }} @endif value="{{ $i }}">{{ $i }}</option>
								@endfor
							</select>
						</div>
					</div>
					<div class="col-md-1 col-sm-6 col-xs-3">
						<label>Guests</label><br>
                    	<select class="selectpicker" name="guests" id="guests">
							@for($i=1; $i<5; $i++)
								<option @if(Request::get('guests')==$i) {{ 'selected' }} @endif value="{{ $i }}">{{ $i }}</option>
							@endfor
						</select>
					</div>
				

				<div class="col-md-2 col-sm-6 col-xs-12">
					<div class="form-gp">
						<button type="submit" class="modify-search-button btn transition-effect">MODIFY SEARCH</button>
					</div>
				</div>
			</form>
		</div>
	</div>
<!-- END: MODIFY SEARCH -->

<!-- START: LISTING AREA-->
<div class="row">
	<div class="container">
		@if(count($data) > 0 && !$errors->any() && !Session::has('msg'))
		<!-- START: FILTER AREA -->
		<div class="col-md-3 clear-padding" style="display: none;">
			<div class="filter-head text-center">
				<h4>{{ count($data) }} Result Found Matching Your Search.</h4>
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

			<div class="clearfix visible-xs-block"></div>
			<div class="col-sm-2 view-switcher">
				<div class="pull-right">
					<a class="switchgrid" title="Grid View">
						<i class="fa fa-th-large"></i>
					</a>
					<a class="switchlist active" title="List View">
						<i class="fa fa-list"></i>
					</a>
				</div>
			</div>
			<div class="clearfix"></div>
			<!-- START: HOTEL LIST VIEW -->
			<div class="switchable col-md-12 clear-padding">
				@if(count($data) > 0 && !$errors->any() && !Session::has('msg'))
				@foreach($data as $d)
				<div class="hotel-list-view">
					<div class="wrapper">
						<div class="col-md-4 col-sm-6 switch-img clear-padding">
							@if(!empty($d->location->photos))
							<img src="{{ $d->location->photos[0]->filename }}" alt="parking">
							@endif
						</div>
						<div class="col-md-6 col-sm-6 hotel-info">
							<div class="padd-bot-10">
								<div class="hotel-header">
									<h5>{{ $d->location->name }} 
										{{-- <span><i class="fa fa-star-o colored"></i><i class="fa fa-star-o colored"></i><i class="fa fa-star-o colored"></i><i class="fa fa-star-o colored"></i><i class="fa fa-star-o colored"></i></span> --}}
									</h5>
									<p>
										<i class="fa fa-map-marker"></i>
										{{ $d->location->address }}, {{ $d->location->city }} 
										<br><i class="fa fa-phone"></i>{{ $d->location->phone }}
									</p>
								</div>
								<div class="hotel-desc padd-l-5">
									<p><b>Type:</b> {{ $d->type_name }}</p>
								</div>
								@php
								$sold_out=Request::get('type')."_sold_out";
								@endphp
								@if(Request::get('type')=="room" && $d->cost->reservation->$sold_out==false)
								<div class="hotel-desc padd-l-5">
									<p style="color: green;"><b>Available rooms:</b> {{ $d->cost->reservation->available_rooms }}</p>
								</div>
								@elseif(Request::get('type')=="parking" && $d->cost->reservation->$sold_out==false)
								<div class="hotel-desc padd-l-5">
									<p style="color: green;"><b>Available spots:</b> {{ $d->cost->reservation->available_spots }}</p>
								</div>
								@endif

								@if($d->location->amenities)
								<div class="hotel-facility padd-l-5">
									<b>Amenities: </b><br>
									@foreach($d->location->amenities as $am)
									   <div><i class="fa fa-check"></i> {{ $am->display_name }}</div>
									@endforeach

									{{-- <p><i class="fa fa-wifi" title="Free Wifi"></i><i class="fa fa-bed" title="Luxury Bedroom"></i><i class="fa fa-taxi" title="Transportation"></i><i class="fa fa-beer" title="Bar"></i><i class="fa fa-cutlery" title="Restaurant"></i></p> --}}
								</div>
								@endif
							</div>
						</div>
						<div class="clearfix visible-sm-block"></div>
						<div class="col-md-2 rating-price-box text-center clear-padding">
							<div class="rating-box">
								<div class="tripadvisor-rating">
									<img src="assets/images/tripadvisor.png" alt="cruise"><span>4.5/5.0</span>
								</div>
								<div class="user-rating">
									<i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i>
									<span>Guest Reviews</span>
								</div>
							</div>
							<div class="room-book-box">
								<div class="price">
									@if($d->cost->reservation->sold_out==false)
									<h5>${{ $d->cost->rates[0]->price }}/Per Day</h5>
									@endif
								</div>
								<div class="book">
									@if((Request::get('type')=="parking" && $d->cost->reservation->parking_sold_out) || (Request::get('type')=="room" && $d->cost->reservation->room_sold_out))
									<a style="opacity: 0.5;" href="javascript:void(0)" disabled="disabled">Sold Out</a>
									@else
									<a href="{{ url('bundle/detail').'?location='.$d->location->id.'&check_in='.Request::query('check_in').'&check_out='.Request::query('check_out').'&spots='.Request::query('spots').'&room='.Request::query('room').'&guests='.Request::query('guests').'&type='.Request::query('type') }}">SELECT
									</a>
									@endif
								</div>
							</div>
						</div>
					</div>
				</div>
				@endforeach
				@else
				<h3 class="text-center text-blue">No result found</h3>
				@endif
				<!-- END: HOTEL LIST VIEW -->
			</div>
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
		@elseif($errors->any() && Session::has('msg'))
		<div class="col-md-12">
			<div class="hotel-list-view">
			<h3 class="text-center text-blue"><b>No result found<b></h3>
			</div>
			<br>
		</div>
		@else
		<div class="col-md-12">
			<div class="hotel-list-view">
				<h3 class="text-center text-blue"><b>SOLD OUT<b></h3>
			</div>
			<br>
		</div>
		@endif
	</div>
</div>
<!-- END: LISTING AREA -->

@endsection

@push('script')
<script>
	/* Price Range Slider */
	$(function() {
		var price=$("#price_range").val();
		if(price!=""){
			price=JSON.parse("["+price.toString()+"]");
		}else{
			price=[1,1000];
		}

		"use strict";
		$( "#price-range" ).slider({
		  range: true,
		  min: 0,
		  max: 1000,
		  values: price,
		  slide: function( event, ui ) {
			$("#amount").val( "$ " + ui.values[ 0 ] + " - $ " + ui.values[ 1 ] );
			//console.log(ui.values[0]+","+ui.values[ 1 ]);
			$("#price_range").val(ui.values[0]+","+ui.values[ 1 ]);
			reloadPage();
		  }
		});

		$( "#amount" ).val("$" + $("#price-range").slider("values", 0) +
		  " - $" + $( "#price-range" ).slider("values", 1));

	  });
	var interval;
	function reloadPage(){
		clearInterval(interval);
        interval = setTimeout(function() {
        	$("#loader").fadeIn();
        	var currentUrl = document.location.toString();
			var url = new URL(currentUrl);
			url.searchParams.set("price", $("#price_range").val());
		    window.location.href=url.href;
		  }, 1000);
	}
</script>
@endpush