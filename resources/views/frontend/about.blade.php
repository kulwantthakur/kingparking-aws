@extends('layouts.master')

@section('content')

<!-- BEGIN: PAGE TITLE SECTION -->
<section>
		<!-- START: PAGE TITLE -->
	<div class="row">
      <img class="cover_image img-responsive" src="{{ asset('assets/images/about_us.jpeg') }}">
		{{-- <div class="container clear-padding text-center flight-title">
			<h3>Terms & Conditions</h3>
		</div> --}}
	</div>
	<!-- END: PAGE TITLE -->
</section>	
<!-- END: PAGE TITLE SECTION -->

<!-- BEGIN: CONTENT SECTION -->	
<section>
	<!-- START: ABOUT-US -->
	<div class="row about-intro">
		<div class="container clear-padding">
			<div class="col-md-12 col-sm-12">
				<h2>About Us</h2>
				<p>KingParking.us provides travelers the most affordable and convenient airport and seaport parking throughout the United States.
				KingParking.us helps travelers do that exact thing with all of their parking needs.We are committed to providing our customers with premium convenient and safe parking services at affordable prices at airport and seaport locations.
				KingParking.us provides the right alternative to the challenges a traveler might have when parking is booked or pricing is sky-high. We do the hard work for our customers by providing them the best parking value available in the market.
				Enjoy peace of mind that your parking spot is guaranteed instantly when booking online. When booking with king Parking, we will provide you with the full address, driving directions and phone number of the actual lot.
					We just make it easy for you to find what you are looking for. Valet or self-park, we are here to help you find it and at the best price. Reserve parking online for a guaranteed spot at a guaranteed low rate.</p>
				<h2>Cancellation Policy</h2>
				<p>
				Free cancellation of your reservation for a FULL REFUND any time up to and including your scheduled arrival date and time. If credits were used for some or all of your reservation that amount will be refunded in the same form. We will not accept any cancellation after the scheduled arrival date and time.
				You may cancel your reservation by following the procedures describedon the website:
				     • Click the link and fill out the request: <a href="{{ url('profile') }}">Click here</a>
				</p>

				<br><br>
		<div class="row">

		<div class="overlay">
			<div class="container clear-padding">
				<div class="service-right">
<h2 class="text-center">OUR SERVICES</h2>
				<div class="col-md-6 col-sm-6 text-center service">
						<i class="fa fa-suitcase"></i>
						<div class="service-desc">
							<h5>Parking BOOKING</h5>
							<p>KingParking.us provides travelers the most affordable and convenient Parking Booking</p>
						</div>
					</div>
					<div class="col-md-6 col-sm-6 text-center service">
						<i class="fa fa-ship"></i>
						<div class="service-desc">
							<h5>CRUISE BOOKING</h5>
							<p>KingParking.us provides travelers the most affordable and convenient Cruise Port Booking</p>
						</div>
					</div>
					<div class="clearfix"></div>
					
					{{-- <div class="col-md-6 col-sm-6 text-center service">
						<i class="fa fa-plane"></i>
						<div class="service-desc">
							<h5>FLIGHT BOOKING</h5>
							<p>KingParking.us provides travelers the most affordable and convenient Flight Booking</p>
						</div>
					</div>
					<div class="col-md-6 col-sm-6 text-center service">
						<i class="fa fa-bed"></i>
						<div class="service-desc">
							<h5>HOTEL BOOKING</h5>
							<p>KingParking.us provides travelers the most affordable and convenient Hotel Booking</p>
						</div>
					</div> --}}
			</div>
			</div>
			</div>
			</div>
			</div>
			
		</div>
	</div>
	<!-- END: ABOUT-US -->
	
	
	<!-- START: OUR SERVICE -->
{{-- 	<div class="row our-service">
		<div class="overlay">
			<div class="container clear-padding">
				<div class="service-right col-md-12">
					<div class="col-md-12"></div>
					
					<div class="clearfix"></div>
				</div>
			</div>
		</div>
	</div> --}}
	<!-- END: OUR SERVICE -->
	
</section>
<!-- END: CONTENT SECTION -->

@endsection