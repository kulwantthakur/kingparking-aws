@extends('layouts.master')

@section('content')


<!-- START: MODIFY SEARCH -->
<div class="row modify-search modify-flight">
	<div class="container clear-padding">
		<input type="hidden" name="location_id" id="location_id">
		<input type="hidden" name="go_to" id="go_to">
		<form method="GET" action="{{ url('reservation') }}">
			<div class="col-md-3 col-sm-6 col-xs-6">
				<div class="form-gp">
					<label>Departure Airport</label>
					<select name="location" class="selectpicker" data-live-search="true">
						@foreach($airports as $ap)
						<option @if(Request::get('location')==$ap->id || Request::segment(1)==$ap->slug) {{ "selected" }} @endif value="{{ $ap->id }}">{{ $ap->name }}</option>
						@endforeach
					</select>
				</div>
			</div>
			
			<div class="col-md-3 col-sm-6 col-xs-6">
				<div class="form-gp">
					<label>Check in</label>
					<div class="input-group">
						<input type="text" required name="check_in" autocomplete="off" value="{{ Request::query('check_in') }}" class="form-control" id="parking_check_in" placeholder="DD/MM/YYYY">
						<span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
					</div>
				</div>
			</div>
			
			<div class="col-md-3 col-sm-6 col-xs-6">
				<div class="form-gp">
					<label>Check out</label>
					<div class="input-group">
						<input type="text" required name="check_out" autocomplete="off" value="{{ Request::query('check_out') }}" class="form-control" id="parking_check_out" placeholder="DD/MM/YYYY">
						<span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
					</div>
				</div>
			</div>
			
			@if(Request::get('type')!="room")
			<div class="col-md-2 col-sm-6 col-xs-3">
				<div class="form-gp">
					<label>Spots</label>
					<select class="selectpicker" name="spots" id="spots">
						@for($i=1; $i<6; $i++)
						<option @if(Request::get('spots')==$i) {{ 'selected' }} @endif value="{{ $i }}">{{ $i }}</option>
						@endfor
					</select>
				</div>
			</div>
			@else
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
			@endif
			
			<input type="hidden" name="cruise" value="{{ Request::get('cruise')=="" ? 0:Request::get('cruise') }}">
			<input type="hidden" name="type" id="type" value="{{ Request::get('type')==""? "parking" : Request::get('type') }}">
			
			<div class="col-md-2 col-sm-6 col-xs-12">
				<div class="form-gp">
					<button type="submit" id="modifySearch" class="modify-search-button btn transition-effect">SEARCH</button>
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
					<!-- START: HOTEL LIST VIEW -->
					<div class="switchable col-md-12 clear-padding">
						@if(!isset($_GET['type']) || Request::get('type')=='parking')
						<h1 style="margin-top: 50px; margin-left: 20px; font-size: 30px;">Parking at {{ $airport->name }}</h1><hr>
						@endif
						@foreach($data as $d)
						<?php
						/*$link=url('reservation/detail').'?location='.$d->location->id.'&check_in='.Request::query('check_in').'&check_out='.Request::query('check_out').'&spots='.Request::query('spots').'&room='.Request::query('room').'&guests='.Request::query('guests').'&type='.Request::query('type');
						if((Request::get('type')=="parking" && @$d->cost->reservation->parking_sold_out) || (Request::get('type')=="room" && @$d->cost->reservation->room_sold_out)){
							$link="";
						}*/
						
						//to put specific location on sold out
						// || @$d->location->id==102
						
						$sold_out=0;
						$type= empty(Request::get('type'))===true ? 'parking': Request::get('type');
						if(($type=="parking" && @$d->cost->reservation->parking_sold_out) || ($type=="room" && @$d->cost->reservation->room_sold_out) || @$d->location->id==45){
							$sold_out=1;
						}
						?>
						<div class="hotel-list-view">
							<div class="wrapper">
								<div class="col-md-4 col-sm-6 switch-img clear-padding">
									@if(!empty($d->location->photos))
									@if($d->location->id==35)
									<img src="{{ isset($d->location->photos[0]) ? $d->location->photos[0]->filename : "" }}" alt="parking">
									@else
									<img src="{{ isset($d->location->photos[1]) ? $d->location->photos[1]->filename : $d->location->photos[0]->filename }}" alt="parking">
									@endif
									@endif
								</div>
								<div class="col-md-6 col-sm-6 hotel-info">
									<div class="padd-bot-10 padd-top-10">
										<div class="hotel-header">
											<a style="display:none;" href="javascript:void(0);" onclick="showModal(<?php echo $d->location->id ?>, <?php echo $sold_out ?>, 'detail')" id="{{ $d->location->id }}">{{ $d->location->name }}</a>
											<div>
												<?php
												/* if(!isset($_GET['type'])){
													$detail_url='javascript:void(0)';
												}else{
													$detail_url=($link==''? 'javascript:void(0)':$link);
													//$detail_url=($link==''? 'javascript:void(0)':$link.'#reviews');
												}*/
												$review_count=$reviews=Helpers::getReviews($d->location->id)->count();
												?>
												@if($review_count)
												<a href="javascript:void(0)" onclick="openReviewModal({{ $d->location->id  }})">
													<i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i>
													<span> ({{ $review_count }})</span>
												</a>
												@else
												<a href="javascript:void(0)" onclick="javascript:void(0)">
													<i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i>
													<span> ({{ $review_count }})</span>
												</a>
												@endif
											</div>
										</div>
										<div class="mrg-5">
											<a href="javascript:void(0);" onclick="showModal(<?php echo $d->location->id ?>, <?php echo $sold_out ?>, 'detail')">
												{{ str_replace($d->location->zip_code, '', $d->location->address) }} - {{ $d->location->zip_code }} 
											</a>
										</div>
										<div class="hotel-desc padd-l-5">
											<b>Type:</b> {{ $d->type_name }}<br>
											@if(!empty($d->location->shuttle_info_details))
											<b>Shuttle Available</b><br>
											@endif
											<p>
												<?php 
												/*$loc=App\Models\Location::where('location_id', $d->location->id)->first();
												if(!empty($loc->distance)){
													echo $loc->distance.' '.$loc->distance_type.' from airport';
												}*/
												echo Helpers::calculate_distance($airport->lat, $airport->lng, $d->location->latitude, $d->location->longitude, $unit='M').' mi from airport';
												?>
											</p>
											@if(!empty($d->cost))
											@if($type=="room" && $sold_out==0)
											<p style="color: green;"><b>Available rooms:</b> {{ $d->cost->reservation->available_rooms }}</p>
											@elseif($type=="parking" && $sold_out==0)
											<p style="color: green;"><b>Available spots:</b> {{ $d->cost->reservation->available_spots }}</p>
											@endif
											@endif
											
											@if($d->location->amenities)
											@foreach($d->location->amenities as $am)
											<div class="amenities"><i class="fa fa-check"></i> {{ $am->display_name }}</div>
											@endforeach
											@endif
										</div>
									</div>
								</div>
								<div class="clearfix visible-sm-block"></div>
								<div class="col-md-2 rating-price-box text-center clear-padding">
									<div class="rating-box">
										<div class="tripadvisor-rating">
											<img src="assets/images/tripadvisor.png" alt="cruise"><span>4.5/5.0</span>
										</div>
										<div class="user-rating">
											<?php
											/* if(!isset($_GET['type'])){
												$detail_url='javascript:void(0)';
											}else{
												$detail_url=($link==''? 'javascript:void(0)':$link);
												//$detail_url=($link==''? 'javascript:void(0)':$link.'#reviews');
											}*/
											// $review_count=App\Models\Review::where('location_id', $d->location->id)->count();
											?>
											{{-- @if($review_count)
												<a href="javascript:void(0)" onclick="openReviewModal({{ $d->location->id  }})">
													<i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><br>
													<span>Reviews ({{ $review_count }})</span>
												</a>
												@else
												<a href="javascript:void(0)" onclick="javascript:void(0);">
													<i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><br>
													<span>Reviews ({{ $review_count }})</span>
												</a>
												@endif --}}
												<img src="{{ url('assets/images/logo/logo_blue_bg.png') }}" alt="parking">
											</div>
										</div>
										<div class="room-book-box" onclick="showModal(<?php echo $d->location->id ?>, <?php echo $sold_out ?>, 'summary')" id="{{ $d->location->id }}">
											<div class="price">
												@if(!empty($d->cost->rates))
												<h5>${{ $d->cost->rates[0]->price }}/Per Day</h5>
												@endif
											</div>
											<div class="book">
												@if(empty($d->cost) || $sold_out==1)
												<a style="opacity: 0.5;" href="javascript:void(0)" disabled="disabled">Sold Out</a>
												@else
												<a href="javascript:void(0)">PARK HERE</a>
												@endif
											</div>
										</div>
									</div>
								</div>
							</div>
							@endforeach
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
					
					
					<!-- Modal -->
					<div class="modal fade" id="dateModal" role="dialog">
						<div class="modal-dialog">
							<div class="modal-content" style="max-width: 510px;">
								<div class="modal-header">
									<button type="button" onclick="closeModal('dateModal');" aria-label="Close" class="close"><span aria-hidden="true">×</span></button>
									<h5 class="modal-title">Select dates/times to continue</h5>
								</div>
								<div class="modal-body">
									<div class="form-group">
										<label for="from_date">Check-in Date/Time</label>
										<div class="date-time-group">
											<input style="border-radius: 0px !important;" type="text" required name="modal_check_in" id="modal_check_in" autocomplete="off" value="{{ Request::query('check_in') }}" class="form-control date hasDatepicker check_in" placeholder="DD/MM/YYYY">
											<div class="time">
												<select id="from_time" class="form-control">
													<option value=""> -- Select Time -- </option>
													<option value="01:00"> 01:00 am </option>
													<option value="01:30"> 01:30 am </option>
													<option value="02:00"> 02:00 am </option>
													<option value="02:30"> 02:30 am </option>
													<option value="03:00"> 03:00 am </option>
													<option value="03:30"> 03:30 am </option>
													<option value="04:00"> 04:00 am </option>
													<option value="04:30"> 04:30 am </option>
													<option value="05:00"> 05:00 am </option>
													<option value="05:30"> 05:30 am </option>
													<option value="06:00"> 06:00 am </option>
													<option value="06:30"> 06:30 am </option>
													<option value="07:00"> 07:00 am </option>
													<option value="07:30"> 07:30 am </option>
													<option value="08:00"> 08:00 am </option>
													<option value="08:30"> 08:30 am </option>
													<option value="09:00"> 09:00 am </option>
													<option value="09:30"> 09:30 am </option>
													<option value="10:00"> 10:00 am </option>
													<option value="10:30"> 10:30 am </option>
													<option value="11:00"> 11:00 am </option>
													<option value="11:30"> 11:30 am </option>
													<option value="12:00"> 12:00 pm </option>
													<option value="12:30"> 12:30 pm </option>
													<option value="13:00"> 01:00 pm </option>
													<option value="13:30"> 01:30 pm </option>
													<option value="14:00"> 02:00 pm </option>
													<option value="14:30"> 02:30 pm </option>
													<option value="15:00"> 03:00 pm </option>
													<option value="15:30"> 03:30 pm </option>
													<option value="16:00"> 04:00 pm </option>
													<option value="16:30"> 04:30 pm </option>
													<option value="17:00"> 05:00 pm </option>
													<option value="17:30"> 05:30 pm </option>
													<option value="18:00"> 06:00 pm </option>
													<option value="18:30"> 06:30 pm </option>
													<option value="19:00"> 07:00 pm </option>
													<option value="19:30"> 07:30 pm </option>
													<option value="20:00"> 08:00 pm </option>
													<option value="20:30"> 08:30 pm </option>
													<option value="21:00"> 09:00 pm </option>
													<option value="21:30"> 09:30 pm </option>
													<option value="22:00"> 10:00 pm </option>
													<option value="22:30"> 10:30 pm </option>
													<option value="23:00"> 11:00 pm </option>
													<option value="23:30"> 11:30 pm </option>
													<option value="00:00"> 12:00 am </option>
													<option value="00:30"> 12:30 am </option>
												</select>
											</div>
										</div>
										<div class="red text-danger" id="check_in_msg"></div>
										<!---->
										<!---->
									</div>
									<div class="form-group">
										<label for="to_date">Check-out Date/Time</label>
										<div class="date-time-group">
											<input style="border-radius: 0px !important;" type="text" required name="modal_check_out" id="modal_check_out" autocomplete="off" value="{{ Request::query('check_out') }}" class="form-control date hasDatepicker check_out" placeholder="DD/MM/YYYY">
											<div class="time">
												<select id="to_time" class="form-control">
													<option value=""> -- Select Time -- </option>
													<option value="01:00"> 01:00 am </option>
													<option value="01:30"> 01:30 am </option>
													<option value="02:00"> 02:00 am </option>
													<option value="02:30"> 02:30 am </option>
													<option value="03:00"> 03:00 am </option>
													<option value="03:30"> 03:30 am </option>
													<option value="04:00"> 04:00 am </option>
													<option value="04:30"> 04:30 am </option>
													<option value="05:00"> 05:00 am </option>
													<option value="05:30"> 05:30 am </option>
													<option value="06:00"> 06:00 am </option>
													<option value="06:30"> 06:30 am </option>
													<option value="07:00"> 07:00 am </option>
													<option value="07:30"> 07:30 am </option>
													<option value="08:00"> 08:00 am </option>
													<option value="08:30"> 08:30 am </option>
													<option value="09:00"> 09:00 am </option>
													<option value="09:30"> 09:30 am </option>
													<option value="10:00"> 10:00 am </option>
													<option value="10:30"> 10:30 am </option>
													<option value="11:00"> 11:00 am </option>
													<option value="11:30"> 11:30 am </option>
													<option value="12:00"> 12:00 pm </option>
													<option value="12:30"> 12:30 pm </option>
													<option value="13:00"> 01:00 pm </option>
													<option value="13:30"> 01:30 pm </option>
													<option value="14:00"> 02:00 pm </option>
													<option value="14:30"> 02:30 pm </option>
													<option value="15:00"> 03:00 pm </option>
													<option value="15:30"> 03:30 pm </option>
													<option value="16:00"> 04:00 pm </option>
													<option value="16:30"> 04:30 pm </option>
													<option value="17:00"> 05:00 pm </option>
													<option value="17:30"> 05:30 pm </option>
													<option value="18:00"> 06:00 pm </option>
													<option value="18:30"> 06:30 pm </option>
													<option value="19:00"> 07:00 pm </option>
													<option value="19:30"> 07:30 pm </option>
													<option value="20:00"> 08:00 pm </option>
													<option value="20:30"> 08:30 pm </option>
													<option value="21:00"> 09:00 pm </option>
													<option value="21:30"> 09:30 pm </option>
													<option value="22:00"> 10:00 pm </option>
													<option value="22:30"> 10:30 pm </option>
													<option value="23:00"> 11:00 pm </option>
													<option value="23:30"> 11:30 pm </option>
													<option value="00:00"> 12:00 am </option>
													<option value="00:30"> 12:30 am </option>
												</select>
											</div>
										</div>
										<div class="red text-danger" id="check_out_msg"></div>
									</div>
								</div>
								<div class="modal-footer">
									<button class="btn search-button btn transition-effect mrg-top-0" id="continue">Continue </button>
									<button class="btn btn-light" onclick="closeModal('dateModal');">Close</button>
								</div>
							</div>
						</div>
					</div>
					<!--review modal-->
					<div class="modal fade" id="reviewModal" role="dialog">
						<div class="modal-dialog">
							<div class="modal-content">
								<div class="modal-header">
									<button type="button" onclick="closeModal('reviewModal');" aria-label="Close" class="close"><span aria-hidden="true">×</span></button>
									<h3 class="tab-heading" id="reviews">Reviews</h3>
								</div>
								<div class="modal-body" >
									<div id="review-modal-body" class="guest-review">
										
									</div>
								</div>
								<div class="modal-footer">
									<button class="btn btn-light" onclick="closeModal('reviewModal');">Close</button>
								</div>
							</div>
						</div>
					</div>
					<!--review modal end-->
					
				</div>
				
				@endsection
				
				@push('script')
				<script>
					function openModal(id){
						$('#'+id).modal("show");
					}
					function closeModal(id){
						$('#'+id).modal("hide");
					}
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
						
						//check if date is selected
						// $('.rating-price-box').click(function(){
							// 	$('#location_id').val($(this).attr("id"));
							// 	$('#dateModal').modal("show");
							//   // if($('.check_in').val()==''){
								//   // 		$('.check_in').focus();
								//   // 		return false;
								//   // 	}else if($('.check_out').val()==''){
									//   // 		$('.check_out').focus();
									//   // 		return false;
									// 	 //  //}else if($('#type').val()==''){
										//   // }
										// });
										
									});
									function showModal(id, sold_out, go_to){
										if(sold_out==0){
											$('#location_id').val(id);
											$('#go_to').val(go_to);
											if(go_to=='detail'){
												let from_date=$('#modal_check_in').val()!="" ? $('#modal_check_in').val():'<?= date("m-d-Y") ?>';
												let to_date=$('#modal_check_out').val()!="" ? $('#modal_check_out').val():'<?= date("m-d-Y") ?>';
												
												let from_time=$('#from_time').val()!="" ? $('#from_time').val():'<?= $check_in_time ?>';
												let to_time=$('#to_time').val()!="" ? $('#to_time').val():'<?= $check_out_time ?>';
												
												let check_in=from_date+' '+from_time;
												let check_out=to_date+' '+to_time;
												let link=base_url+'/reservation/detail?location='+$('#location_id').val()+'&check_in='+check_in+'&check_out='+check_out+'&spots='+$('#spots').val()+'&type=parking&go_to='+$('#go_to').val();
												window.location.href=link;
											}else{
												openModal('dateModal');
											}
										}
									}
									function openReviewModal(id){
										$('#review-modal-body').html('loading...');
										$.ajax({
											// headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
											type: "get",
											//async: false,
											url: base_url+'/location-reviews/'+id,
											contentType: "application/json",
											success: function(res) {
												$('#review-modal-body').html(getReviewString(res));  
											},
											error: function(response) {
											},
										});
										openModal('reviewModal');
									}
									function getReviewString(data){
										var dark_review="dark-review";
										var str='';
										// for(i=0; i < reviews.length; i++){
											$.each(data,function(index,item){
												str +=`<div class="individual-review `+dark_review+`">
													<h4>`+item['author_name']+`
														<i class="fa fa-star"></i>
														<i class="fa fa-star"></i>
														<i class="fa fa-star"></i>
														<i class="fa fa-star"></i>
														<i class="fa fa-star"></i>
													</h4>
													<div>`+item['time_description']+`</div>
													<p>`+item['review_text']+`</p>
												</div>
												<div class="clearfix"></div>`;
												//<p>(`+item['review_date']+`)</p>
												if(dark_review==""){
													dark_review="dark-review";
												}
												else{
													dark_review="";
												}
											});
											return str;
										}
										
										// $('#modifySearch').click(function(){
											// 	if($('.check_in').val()==''){
												//   		$('.check_in').focus();
												//   		return false;
												// 	}else if($('.check_out').val()==''){
													// 		$('.check_out').focus();
													//   		return false;
													// 	}
													// });
													
													$('#continue').click(function(){
														if($('#modal_check_in').val()==''){
															$('#modal_check_in').focus();
															$('#check_in_msg').text('Check in date/time required');
															return false;
														}else if($('#modal_check_out').val()==''){
															$('#modal_check_out').focus();
															$('#check_out_msg').text('Check out date/time required');
															return false;
														}else if($('#from_time').val()==''){
															$('#from_time').focus();
															$('#check_in_msg').text('Check in time required');
															return false;
														}else if($('#to_time').val()==''){
															$('#to_time').focus();
															$('#check_out_msg').text('Check out time required');
															return false;
														}else{
															let check_in=$('#modal_check_in').val()+' '+$('#from_time').val();
															let check_out=$('#modal_check_out').val()+' '+$('#to_time').val();
															
															let now = new Date();
															if(Date.parse(check_in)-Date.parse(new Date())<0){
																$('#check_in_msg').text('Please choose date after '+  now.toLocaleString());
																return false;
															}
															$("#continue").attr('disabled', true);
															let link=base_url+'/reservation/detail?location='+$('#location_id').val()+'&check_in='+check_in+'&check_out='+check_out+'&spots='+$('#spots').val()+'&type=parking&go_to='+$('#go_to').val();
															window.location.href=link;
														}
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