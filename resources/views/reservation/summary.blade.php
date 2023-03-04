@extends('layouts.master')

@section('content')
	<!-- START: PAGE TITLE -->
	{{-- <div class="row page-title">
		<div class="container clear-padding text-center">
			<h3>YOUR SELECTION</h3>
			<h4>{{ $location->name }}</h4>
			<span><i class="fa fa-calendar"></i> Check In: {{ Helpers::getStringDate(Session::get('from')) }} <i class="fa fa-calendar"></i> Check Out: {{ Helpers::getStringDate(Session::get('to')) }} <i class="fa fa-map-marker"></i>{{ Session::get('spots') }}</span>
		</div>
	</div> --}}
	<!-- END: PAGE TITLE -->
	@php 
	$res=Session::get('reservation'); 
	$sold_out=0;
	if(isset($types->cost->reservation->parking_sold_out) && $types->cost->reservation->parking_sold_out){
		$sold_out=1;	
	}
	
	@endphp
	
	<!-- START: BOOKING TAB -->
	<div class="row booking-tab">
		<div class="container clear-padding">
			<ul class="nav nav-tabs">
				{{-- data-toggle="tab" href="#review-booking" --}}
				<li class="col-md-12 col-sm-12 col-xs-12"><a class="text-center"><i class="fa fa-calendar"></i> <span style="text-transform: capitalize;">{{  $res['type']; }} Booking Summary</span></a></li>
				{{-- <li class="col-md-4 col-sm-4 col-xs-4"><a data-toggle="tab" href="#passenger-info" class="text-center"><i class="fa fa-male"></i> <span>Passenger Info</span></a></li>	 --}}
				{{-- <li class="col-md-6 col-sm-6 col-xs-6"><a data-toggle="tab" href="#billing-info" class="text-center"><i class="fa fa-check-square"></i> <span>Billing Info</span></a></li> --}}
			</ul> 
		</div>
	</div>

	<div class="row booking-detail">
		<div class="container clear-padding">
			<div class="tab-content">
				<div id="review-booking" class="tab-pane fade in active">
					<div class="col-md-8 col-sm-8">
						<div class="location-box">
							<h4 class="header-box">Your Selected location  <?= $sold_out==1? 'is <b class="text-danger">Sold Out</b>':"" ?></h4>
							<div class="booking-summary-v2">
								<div class="col-md-3 col-sm-6 clear-padding">
									@if($location->photos)
									<img src="{{ $location->photos[0]->filename }}" alt="cruise">
									@endif
								</div>
								<div class="col-md-7 col-sm-6">
									<h4 class="text-blue">{{ $location->name }}</h4>
									<p><b><i class="fa fa-map-marker"></i> {{ $location->address.', '.$location->city.', '.$location->state->code.', '.$location->country->code }}</b></p>
									{{-- <div class="col-md-12 col-sm-6 col-xs-6 clear-padding">
										<p>Check In</p>
										<p><i class="fa fa-calendar"></i> {{ Helpers::getStringDate(Session::get('from')) }}</p>
									</div>
									<div class="col-md-12 col-sm-6 col-xs-6 clear-padding">
										<p>Check Out</p>
										<p><i class="fa fa-calendar"></i> {{ Helpers::getStringDate(Session::get('to')) }}</p>
									</div> --}}
									<div class="padd-bot-10">
										@if(Session::get('reservation')['type']=="parking")
										<i class="fa fa-map-marker"></i> 
										Parking Type: <b>{{ $types->type_name }}</b>
										@else
										<i class="fa fa-bed"></i> 
										Room Type: <b>{{ $types->type_name }}</b>
										@endif
									</div>

									{{-- <div class="padd-bot-10">
										<i class="fa fa-clock-o"></i>
										Minimum booking days: <b>{{ $location->minimum_booking_days }} days</b>
									</div> --}}

									@if($res['type']=="parking")
										<div class="padd-bot-10">
											<i class="fa fa-map-marker"></i>
											Spots: <b>{{ $res['spots'] }}</b>
										</div>
									@else
										<div class="padd-bot-10">
											<i class="fa fa-home"></i>
											Number of rooms: <b>{{ $res['room'] }}</b><br>
											<i class="fa fa-users"></i>
											Guests in rooms: <b>{{ $res['guests'] }}</b>
										</div>
									@endif

									@if($location->directions)
									<div class="padd-bot-10">
										<i class="fa fa-hand-o-right"></i>
										Directions: <b>{{ $location->directions }}</b>
									</div>
									@endif

								</div>
								<div class="clearfix visible-sm-block"></div>
								{{-- <div class="col-md-1 text-center">
									<a href="{{ url()->previous() }}">BACK</a>
								</div> --}}
							</div>
						</div>
						<div class="login-box">
							<h3>
								@if(!Auth::check() && Session::get('guest')==null) Sign In
								@elseif(!Auth::check() && Session::get('guest')==1) Guest Mode
								<small class="pull-right mrg-top-10">
									<a style="color: #e97451;" href="{{ url('remove_guest_mode') }}"><i class="fa fa-arrow-left"></i>Back</a>
								</small>
								@else Confirm Booking @endif
							</h3>
							<div class="booking-form row">
								@if(!Auth::check() && Session::get('guest')==null)
								<div class="col-md-6 col-sm-6">
									<div class="social-media-login">
										<a href="{{ url('register') }}" class="button-red"><i class="fa fa-plus"></i>Create Account</a>
									</div>
									<h4>Already have an account?</h4>
									<form method="POST" action="{{ route('login') }}">
										@csrf
										<label>Email</label>
										<input class="form-control" type="email" name="email" placeholder="Enter Your Email" required>
										<label>Password</label>
										<input class="form-control" type="password" name="password" placeholder="Enter Password" required>
										{{-- <a href="#">Forget Password?</a> --}}
										<label style="display: none;"><input type="checkbox" name="remember"> Remember me</label>
										<button type="submit" class="">Login</button>
									</form>
								</div>
								<div class="col-md-6 col-sm-6">
									<div class="social-media-login">
										<h4>Don't have a time? Do it quickly</h4>
										<a href="{{ url('guest') }}" class="button-red"><i class="fa fa-user"></i>Continue as guest</a>
									</div>
								</div>
								@else
								<form method="POST" id="confirm_reservation" action="{{ url('reservation/confirm') }}">
									@csrf
								<div class="passenger-detail-body">
								   <div class="add-new-card">
								   	@if(Session::get('guest')==1 && !Auth::check())
								   	<div class="mrg-bot-30">
										<div class="col-md-6 ol-sm-6">
											<label>Customer Name</label>
											<input class="form-control" value="{{ old('name') }}" required type="text" name="name">
										</div>
										<div class="col-md-6 ol-sm-6">
											<label>Customer Email</label>
											<input class="form-control" value="{{ old('email') }}" required type="text" name="email">
										</div>
										<div class="col-md-6 ol-sm-6">
											<label>Customer Phone</label>
											<input class="form-control" min="0" value="{{ old('phone') }}" required type="number" name="phone">
										</div>
										<div class="col-md-6 ol-sm-6">
											<label>Zipcode</label>
											<input class="form-control" value="{{ old('zip_code') }}" required type="text" name="zip_code">
										</div>
									</div>
								   	@else
									<div class="mrg-bot-30">
										<div class="col-md-6">
											Name:  {{ auth()->user()->first_name.' '.auth()->user()->last_name }}
										</div>
										<div class="col-md-6">
											Email:  {{ auth()->user()->email }}
										</div>
									</div>
									@endif

									@if($location->extra_fields)
									<div class="mrg-bot-30">
										@foreach($location->extra_fields as $f)
										<div class="col-md-6 ol-sm-6">
											<label>{{ $f->label }}</label>
											<input class="form-control" required type="text" name="{{ $f->name }}">
										</div>
										@endforeach
									</div>
									@endif

									@if(Session::get('reservation')['type']=="room")
									<div class="mrg-bot-30">
										@for($i=1; $i<=Session::get('reservation')['room']; $i++)
										<div class="col-md-6 ol-sm-6">
											<label>Guest name in Room {{ $i }}</label>
											<input class="form-control" required type="text" name="guests_name[]">
										</div>
										@endfor
									</div>
									@endif

									</div>

									<div class="add-new-card">
										<div class="col-md-12"><h4><b>Add Card</b></h4></div>
										<div class="col-md-6 ol-sm-6">
											<label>Card Number</label>
											<input type="text" placeholder="xxxxxxxxxxxxxxxx" value="{{ old('card_number') }}" id="card_number" name="card_number" required class="form-control">
										</div>
										<div class="col-md-6 ol-sm-6">
											<label>CVC Number</label>
											<input type="text" id="cvc" required placeholder="xxx" value="{{ old('cvc') }}" name="cvc" class="form-control">
										</div>
										<div class="col-md-6 ol-sm-6">
											<label>Card Expiry Month</label>
											<select class="form-control" name="expiry_month">
												@foreach(Helpers::getNumber(1,12) as $opt)
												<option value="{{ $opt }}">{{ $opt }}</option>
												@endforeach
											</select>
										</div>
										<div class="col-md-6 ol-sm-6">
											<label>Card Expiry Year</label>
											<select class="form-control" name="expiry_year">
												@foreach(Helpers::getNumber(date('y'), date('y')+8) as $opt)
												<option value="{{ $opt }}">{{ '20'.$opt }}</option>
												@endforeach
											</select>
										</div>

										<div class="col-md-6 ol-sm-6">
											<label>Do you have coupon code?</label>
											<input type="text" id="coupon" placeholder="Enter valid coupon code here" value="{{ old('coupon') }}" name="coupon" class="form-control">
											<a href="javascript:void(0)" id="btn-coupon" class="btn btn-sm btn-success" style="max-width: 100px;" max="10" onclick="verifyCoupon()">Verify Coupon</a>
											<div id="coupon_msg"></div>
										</div>
										{{-- <div class="col-md-12">
											<label><input type="checkbox" name="alert"> Save this card for future</label>
										</div> --}}
										<div class="col-md-12">
											@if($sold_out==1)
											<button id="sold_out" disabled="true" style="opacity: 0.6;">SOLD OUT</button>
											@else
											<button id="confirm_booking" type="submit">CONFIRM BOOKING <i class="fa fa-chevron-right"></i></button>
											<p id="confirm_text"></p>
											@endif
										</div>
									</div>

									{{-- <div class="payment-seperator clearfix"></div>
									<div class="paypal-pay">
										<h4>Pay Using Paypal</h4>
										<div class="col-md-2 col-sm-2 col-xs-4">
											<i class="fa fa-paypal"></i>
										</div>
										<div class="col-md-10 col-sm-10 col-xs-8">
											<a href="#">CONFIRM BOOKING</a>
										</div>
									</div> --}}
								</div>
								</form>
								@endif
							</div>
						</div>
					</div>
					@php
						$currency=Helpers::getCurrency($location->currency->code);
					@endphp
					<div class="col-md-4 col-sm-4 booking-sidebar">
						<div class="sidebar-item">
							<h4><i class="fa fa-bookmark"></i>Booking Details <a class="pull-right btn btn-sm btn-success" onclick="showModal();">Edit</a></h4>
							<div class="sidebar-body">
								@if($sold_out==1)
								<div class="text-center text-danger">
									<p><b style="font-size: 18px;">Sold Out in selected dates</b></p>
								</div>
								@endif
								<div class="padd-bot-10">Check In 
									<span class="pull-right">
										{{ Helpers::getStringDate($res['from'], 'Y-m-d H:i:s', 'd M Y h:i a') }}
									</span>
								</div>
								<div class="padd-bot-10">Check Out 
									<span class="pull-right">
										{{ Helpers::getStringDate($res['to'], 'Y-m-d H:i:s', 'd M Y h:i a') }}
									</span>
								</div>
								<div class="padd-bot-10">Days of parking
									<span class="pull-right">
										{{ $types->cost->rates[0]->number_of_days }}
									</span>
								</div>
								@if(isset($types->cost->warning))
								<div class="text text-danger">
									<b>Note: {{ $types->cost->warning }}</b>
								</div>
								@endif

								<hr>
								<div class="padd-bot-10">
									{{-- {{ $currency."".$types->price }} <span class="text-blue">x</span> {{ $types->number_of_days }} days --}}
									Subtotal
									<span class="pull-right">
										{{ $currency."".$types->cost->reservation->sub_total }}
									</span>
								</div>
								@foreach($types->cost->reservation->fees as $fee)
								@if($fee->id!=25)
								<div class="padd-bot-10">{{ $fee->name }}
									<span class="pull-right">
										{{ $currency."".$fee->total }}
									</span>
								</div>
								@endif
								@endforeach

								<div class="padd-bot-10">Service Fee
									<span class="pull-right">
										@if($location->currency->code=="CAD")
										{{ $currency."".Helpers::convertTo("USD", Helpers::getServiceFee($location->currency->code), "CAD") }}
										@else
										{{ $currency."".Helpers::convertTo("USD", Helpers::getServiceFee($location->currency->code)) }}
										@endif
									</span>
								</div>
								@if($types->cost->reservation->tax_total!=0)
								<div class="padd-bot-10">Taxes
									<span class="pull-right">
										{{ $currency."".$types->cost->reservation->tax_total }}
									</span>
								</div>
								@endif
								<hr>
								<div class="padd-bot-10">Due at Location
									<span class="pull-right">
									 {{ $currency."".$types->cost->reservation->due_at_location }}
									</span>
								</div>
								<div class="padd-bot-10 text-blue font-20">Pay Now
									<span class="pull-right">
										{{ $currency."".$res['pay_now'] }}
									</span>
								</div>
								<hr>
								
								<div class="total text-blue">Total
									<span class="pull-right">
										{{ $currency."".$res['grand_total'] }}
									</span>
								</div>
							</div>
						</div>
						{{-- <div class="sidebar-item contact-box">
							<h4><i class="fa fa-phone"></i>Need Help?</h4>
							<div class="sidebar-body text-center">
								<p>Need Help? Call us or drop a message. Our agents will be in touch shortly.</p>
								<h2>+{{ $location->phone }}</h2>
							</div>
						</div> --}}
					</div>
				</div>
				{{-- <div id="passenger-info" class="tab-pane fade">
					<div class="col-md-8 col-sm-8">
						<div class="passenger-detail">
							<h3>Guest Details</h3>
							<div class="passenger-detail-body">
								<form >
									<div class="col-md-6 ol-sm-6">
										<label>First Name</label>
										<input type="text" name="firstname" required class="form-control">
									</div>
									<div class="col-md-6 ol-sm-6">
										<label>Last Name</label>
										<input type="text" name="lastname" required class="form-control">
									</div>
									<div class="col-md-6 ol-sm-6">
										<label>Email</label>
										<input type="email" name="email" required class="form-control">
									</div>
									<div class="col-md-6 ol-sm-6">
										<label>Verify Email</label>
										<input type="email" name="verify_email" class="form-control">
									</div>
									<div class="col-md-6 ol-sm-6">
										<label>Country Code</label>
										<select name="countrycode" class="form-control">
											<option>+1 United States</option>
											<option>+1 Canada</option>
											<option>+44 United Kingdom</option>
											<option>+91 India</option>
										</select>
									</div>
									<div class="col-md-6 ol-sm-6">
										<label>Phone Number</label>
										<input type="text" name="phonenumber" class="form-control" required>
									</div>
									<div class="col-md-12">
										<label><input type="checkbox" name="alert"> Send me newsletters and updates</label>
									</div>
									<div class="text-center">
										<button type="submit">CONTINUE <i class="fa fa-chevron-right"></i></button>
									</div>
								</form>
							</div>
						</div>
					</div>
					<div class="col-md-4 col-sm-4 booking-sidebar">
						<div class="sidebar-item">
							<h4><i class="fa fa-phone"></i>Need Help?</h4>
							<div class="sidebar-body text-center">
								<p>Need Help? Call us or drop a message. Our agents will be in touch shortly.</p>
								<h2>+{{ $location->phone }}</h2>
							</div>
						</div>
					</div>
				</div> --}}
			</div>
		</div>
	</div>
	<!-- END: BOOKING TAB -->

	<!-- Modal -->
		<div class="modal fade" id="dateModal" role="dialog">
			<div class="modal-dialog">
				<div class="modal-content" style="max-width: 510px;">
					<div class="modal-header">
						<button type="button" onclick="closeDateModal();" aria-label="Close" class="close"><span aria-hidden="true">×</span></button>
						<h5 class="modal-title">Select dates/times to continue</h5>
					</div>
					<div class="modal-body">
						<div class="form-group">
							<label for="from_date">Check-in Date/Time</label>
							<div class="date-time-group">
								<input style="border-radius: 0px !important;" type="text" required name="modal_check_in" id="modal_check_in" autocomplete="off" value="{{ Helpers::getStringDate($res['from'], 'Y-m-d H:i:s', 'm-d-Y') }}" class="form-control date hasDatepicker check_in" placeholder="DD/MM/YYYY">
								<?php 
								$from_time=Helpers::getStringDate($res['from'], 'Y-m-d H:i:s', 'H:i');
								$to_time=Helpers::getStringDate($res['to'], 'Y-m-d H:i:s', 'H:i')
								 ?>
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
								<input style="border-radius: 0px !important;" type="text" required name="modal_check_out" id="modal_check_out" autocomplete="off" value="{{ Helpers::getStringDate($res['to'], 'Y-m-d H:i:s', 'm-d-Y') }}" class="form-control date hasDatepicker check_out" placeholder="DD/MM/YYYY">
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
						<button class="btn btn-light" onclick="closeDateModal();">Close</button>
					</div>
				</div>
			</div>
		</div>

@endsection

@push('script')
<script>
	var from_time='{{ $from_time  }}';
	var to_time='{{ $to_time  }}';
	@if(Auth::check())
	$('html, body').animate({
        scrollTop: $(".login-box").offset().top
    }, 1000);
    @endif

	$('#confirm_booking').click(function(){
		if($("#card_number").val() !="" && $("#cvc").val() !=""){
	    	$("#confirm_booking").css("opacity", "0.5");
	    	$("#confirm_booking").prop('disabled', true);
			$("#confirm_booking").text('Processing....');
			$("#confirm_text").text('Please wait, It will take a while to complete the process.');
	    	$("#confirm_reservation").submit();
	    }
	});

	function showModal(){
		$('#from_time').val(from_time);
		$('#to_time').val(to_time);
		$('#dateModal').modal("show");
	}
	function closeDateModal(){
		$('#dateModal').modal("hide");
	}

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
			var check_in=$('#modal_check_in').val()+' '+$('#from_time').val();
			var check_out=$('#modal_check_out').val()+' '+$('#to_time').val();
			
			var now = new Date();
			if(Date.parse(check_in)-Date.parse(new Date())<0){
			  	$('#check_in_msg').text('Please choose date after '+  now.toLocaleString());
			  	return false;
			}
			$("#continue").attr('disabled', true);
			var link=base_url+'/reservation/update-time?type_id='+'{{ Request::query('type_id') }}'+'&check_in='+check_in+'&check_out='+check_out;
			window.location.href=link;
		}
	});

	function verifyCoupon(){
		$('#btn-coupon').text('Verifying...');
		let coupon =$('#coupon').val();
		$.ajax({
			type: "GET",
			url: "{{ url('verify-coupon') }}/" + coupon,
			success: function(res) {
				if(res==0){
					$('#btn-coupon').text('Verified');
					$('#coupon_msg').html('<lable class="text-success">Congratulations! You will save $5 on your reservation.</label>');
				}else{
					$('#btn-coupon').text('Try Again!');
					$('#coupon_msg').html('<lable class="text-danger">Sorry, The coupon code is not valid.</label>');
				}
			},
			error: function(response) {
			},
		});
	}

</script>
@endpush