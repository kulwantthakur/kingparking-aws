@extends('layouts.master')

@section('content')

<!-- START: USER PROFILE -->
	<div class="row user-profile">
		<div class="container">
			<div class="col-md-12 user-name">
				<h3>Welcome, {{ auth()->user()->first_name }}</h3>
			</div>
			<div class="col-md-2 col-sm-2">
				<div class="user-profile-tabs">
					<ul class="nav nav-tabs">
						<li class="active"><a data-toggle="tab" href="#profile" class="text-center"><i class="fa fa-user"></i> <span>Profile</span></a></li>
						{{-- <li><a data-toggle="tab" href="#profile-overview" class="text-center"><i class="fa fa-bolt"></i> <span>Overview</span></a></li> --}}
						<li><a data-toggle="tab" href="#booking" class="text-center"><i class="fa fa-history"></i> <span>Bookings</span></a></li>
						{{-- <li><a data-toggle="tab" href="#cards" class="text-center"><i class="fa fa-credit-card"></i> <span>My Cards</span></a></li>
						<li><a data-toggle="tab" href="#complaint" class="text-center"><i class="fa fa-edit"></i> <span>Complaints</span></a></li> --}}
					</ul>
				</div>
			</div>
			<div class="col-md-10 col-sm-10">
				<div class="tab-content">
					<div id="profile-overview" class="tab-pane fade in">
						<div class="col-md-12">
							<div class="brief-info">
								<div class="col-md-2 col-sm-2 clear-padding">
									<img src="{{ asset('assets/images/user/profile.jpg') }}" alt="cruise">
								</div>
								<div class="col-md-10 col-sm-10 mrg-top-30">
									<h3>{{ auth()->user()->first_name." ".auth()->user()->last_name }}</h3>
									<h5><i class="fa fa-envelope-o"></i>{{ auth()->user()->email }}</h5>
									<h5><i class="fa fa-phone"></i>{{ auth()->user()->phone }}</h5>
									{{-- <h5><i class="fa fa-map-marker"></i>Burbank, USA</h5> --}}
								</div>
								<div class="clearfix"></div>
								<div class="brief-info-footer">
									<a data-toggle="tab" href="#profile"><i class="fa fa-edit"></i>Edit Profile</a>
									{{-- <a href="#"><i class="fa fa-plus"></i>Add Travel Preference</a> --}}
								</div>
							</div>
							<div class="clearfix"></div>
							<div class="most-recent-booking">
								<h4>Recent Booking</h4>
								@foreach($data[0]->reservation as $d)
								<div class="field-entry">
									<div class="col-md-9 col-sm-8 col-xs-12 clear-padding">
										<p><i class="fa fa-map-marker"></i>
											{{ @$location->name }}
										</p>
									</div>
									<div class="col-md-3 col-sm-4 col-xs-12">
										@if($d->status)
										<p class="confirmed"><i class="fa fa-check"></i>Confirmed</p>
										@else
										<p class="failed"><i class="fa fa-times"></i>Cancelled</p>
										@endif
									</div>
									{{-- <div class="col-md-2 col-sm-2 col-xs-2 text-center clear-padding">
										<a href="#">Detail</a>
									</div> --}}
								</div>
								@endforeach
								<div class="clearfix"></div>
							</div>
						</div>
						{{-- <div class="col-md-6">
							<div class="user-profile-offer">
								<h4>Offers For You</h4>
								<div class="offer-body">
									<div class="offer-entry">
										<div class="col-md-4 col-sm-4 col-xs-4 offer-left text-center">	
											<p>20% OFF</p>
										</div>
										<div class="col-md-8 col-sm-8 col-xs-8 offer-right">
											<p>Get 20% OFF on flights when you pay with your Bank of America Credit Card. <a href="#">Book Now</a></p>
										</div>
									</div>
									<div class="clearfix"></div>
									<div class="offer-entry">
										<div class="col-md-4 col-sm-4 col-xs-4 offer-left text-center">	
											<p>30% OFF</p>
										</div>
										<div class="col-md-8 col-sm-8 col-xs-8 offer-right">
											<p>Get 30% OFF on flights when you pay with your Bank of America Credit Card. <a href="#">Book Now</a></p>
										</div>
									</div>
									<div class="clearfix"></div>
									<div class="offer-entry">
										<div class="col-md-4 col-sm-4 col-xs-4 offer-left text-center">	
											<p>10% OFF</p>
										</div>
										<div class="col-md-8 col-sm-8 col-xs-8 offer-right">
											<p>Get 10% OFF on flights when you pay with your Bank of America Credit Card. <a href="#">Book Now</a></p>
										</div>
									</div>
									<div class="clearfix"></div>
								</div>
							</div>
							<div class="user-notification">
									<h4>Notification</h4>
									<div class="notification-body">
										<div class="notification-entry">
											<p><i class="fa fa-plane"></i> Domestic Flights Starting from $199 <span class="pull-right">1m ago</span></p>
										</div>
										<div class="notification-entry">
											<p><i class="fa fa-bed"></i> 20% Cashback on hotel booking <span class="pull-right">1h ago</span></p>
										</div>
										<div class="notification-entry">
											<p><i class="fa fa-bolt"></i> 50% off on all items <span class="pull-right">08h ago</span></p>
										</div>
										<div class="notification-entry">
											<p><i class="fa fa-sun-o"></i> New Year special offer <span class="pull-right">1d ago</span></p>
										</div>
										<div class="notification-entry">
											<p><i class="fa fa-plane"></i> Domestic Flights Starting from $199 <span class="pull-right">1m ago</span></p>
										</div>
										<div class="notification-entry">
											<p><i class="fa fa-bed"></i> 20% Cashback on hotel booking <span class="pull-right">1h ago</span></p>
										</div>
									</div>
							</div>
						</div> --}}
					</div>
					<div id="booking" class="tab-pane fade in">
						{{-- <div class="col-md-3 col-sm-3 col-xs-6">
							<form>
								<select class="form-control">
									<option>All Bookings</option>
									<option>Hotel</option>
									<option>Flight</option>
									<option>Holiday</option>
									<option>Cruise</option>
								</select>
							</form>
						</div> --}}
						<div class="clearfix"></div>
						<div class="col-md-12">
							<h3>All Bookings</h3><hr>
							@foreach($data[0]->reservation as $d)
							<div class="item-entry">
							@if($d->api_data)
								<span><a href="{{ route('reservation.manage',base64_encode($d->reservation_number)) }}" style="color:white">Reservation #: {{ $d->reservation_number }}</a></span>
							@else
								<span><a href="{{ route('reservation.manage-parking',base64_encode($d->reservation_number)) }}" style="color:white">Reservation #: {{ $d->reservation_number }}</a></span>
							@endif
							@php
							$location = $d->location; //\App\Models\Location::where('id', $d->location_id)->first();
							@endphp
								<div class="item-content">
									<div class="item-body">
										<div class="col-md-2 col-sm-2 clear-padding text-center">
											<img src="{{ @$location->image }}" alt="{{ @$location->name }}">
										</div>
										<div class="col-md-4 col-sm-4">
											<h4>{{ @$location->name }} 
												{{-- <i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i> --}}
											</h4>
											<p>Check In: {{ Helpers::getStringDate($d->check_in) }} </p>
											<p>Check Out: {{ Helpers::getStringDate($d->check_out) }} </p>
											<p>Booking Type: <i style="text-transform: capitalize;">{{ $d->type }}</i> </p>
										</div>
										<div class="col-md-2 col-sm-2" id="status{{ $d->reservation_number }}">
											@if($d->status=='confirmed')
											<p class="confirmed"><i class="fa fa-check"></i>Confirmed</p>
											@else
											<p class="failed"><i class="fa fa-times"></i>Cancelled</p>
											@endif
										</div>
										<div class="col-md-4 col-sm-4">
											<div class="pull-right">										
											@if(!\Carbon\Carbon::parse($d->check_in)->isPast() && ($d->status=="confirmed"))
												@if($d->api_data)
													<a id="btn{{ $d->reservation_number }}" class="btn btn-danger" style="background:rgb(242, 61, 61)" onclick="cancel('{{ $d->reservation_number }}');" href="javascript:void(0);">Cancel</a>
													<a id="update" class="btn-success" href="{{ route('reservation.manage',base64_encode($d->reservation_number)) }}" style="color:white; background: #5cb85c">Update</a>
												@else
													<a id="ownbtn{{ $d->reservation_number }}" class="btn btn-danger" style="background:rgb(242, 61, 61)" onclick="cancelParking('{{ $d->reservation_number }}');" href="javascript:void(0);">Cancel</a>
													<a id="update" class="btn-success" href="{{ route('reservation.manage-parking',base64_encode($d->reservation_number)) }}" style="color:white; background: #5cb85c">Update</a>
												@endif
											@endif
											{{-- <a class="btn-success" href="{{ url('edit')."/".$d->reservation_number }}">Update</a> --}}
											</div>
										</div>
									</div>
									<div class="item-footer">
										<p><strong>Reservation Date: {{ Helpers::getStringDate($d->created_at) }}</strong>
											<strong class="pull-right">
												Already Paid: {{ Helpers::getCurrency($d->currency_code)."".number_format($d->paid,2) }}<br>
												Order Total: {{ Helpers::getCurrency($d->currency_code)."".number_format($d->total_price,2) }}
											</strong></p>
									</div>
									<div class="clearfix"></div>
									<div class="row">
										<div class="col-sm-12">
											@if(\Carbon\Carbon::parse($d->check_in)->isPast())
												<h5 class="text-danger">Unable to modify or cancel the reservation. The check-in date and time have already passed.</h5>
											@endif
										</div>
									</div>
								</div>
							</div>
							@endforeach
							{{-- <div class="text-center load-more">
								<a href="#">LOAD MORE</a>
							</div> --}}
						</div>
					</div>
					<div id="profile" class="tab-pane fade in active">
						<div class="col-md-6">
							<div class="user-personal-info">
								<h4>Personal Information</h4>
								<div class="user-info-body">
									<form method="POST" action="{{ url('profile/update') }}">
										@csrf
										<div class="col-md-6 col-sm-6">
											<label>First Name</label>
											<input type="text" value="{{ Auth::user()->first_name }}" name="fname" required placeholder="First Name" class="form-control">
										</div>
										<div class="col-md-6 col-sm-6">
											<label>Last Name</label>
											<input type="text" value="{{ Auth::user()->last_name }}" name="lname" required placeholder="Last Name" class="form-control">
										</div>
										<div class="clearfix"></div>
										<div class="col-md-12">
											<label>Email Address</label>
											<input type="email" value="{{ Auth::user()->email }}" name="email" required placeholder="lenore@example.com" class="form-control">
										</div>
										<div class="col-md-12">
											<label>Phone Number</label>
											<input type="text" value="{{ Auth::user()->phone }}" name="phone" required class="form-control">
										</div>

										<div class="col-md-12">
											<label>Address</label>
											<div class="input-group">
												<input name="address" type="text" value="{{ Auth::user()->address }}" class="form-control" placeholder="Address">
											</div>  
										</div>
										<div class="col-md-6">
											<label>City</label>
											<div class="input-group">
												<input name="city" type="text" value="{{ Auth::user()->city }}" class="form-control" placeholder="City">
											</div>  
										</div>
				
										<div class="col-md-6">
											<label>State</label>
											<div class="input-group">
												<input name="state" type="text" value="{{ Auth::user()->state }}" min="0" class="form-control" placeholder="State">
											</div>  
										</div>
										<div class="col-md-6">
											<label>Zip code</label>
											<div class="input-group">
												<input name="zip_code" type="text" value="{{ Auth::user()->zip_code }}" class="form-control" placeholder="Zip code">
											</div>  
										</div>
										<div class="col-md-6">
											<label>Country</label>
											<div class="input-group">
												<select name="country" class="form-control">
													<option @if(Auth::user()->country=="USA") {{ "selected" }} @endif value="USA">USA</option>
													<option @if(Auth::user()->country=="CAN") {{ "selected" }} @endif value="CAN">CAN</option>
												</select>
											</div>  
										</div>

										<div class="clearfix"></div>
										<div class="col-md-6 col-sm-12 col-xs-12 text-center">
											 <button type="submit">Update Profile</button>
										</div>
										{{-- <div class="col-md-6 col-sm-6 col-xs-6 text-center">
											<a href="{{ url('/') }}">CANCEL</a>
										</div> --}}
									</form>
								</div>
							</div>
						</div>
						<div class="col-md-6" style="margin-top: 10px;">
							<div class="user-change-password">
								<h4>Change Password</h4>
								<div class="change-password-body">
									<form method="POST" action="{{ url('update-password') }}">
										@csrf
										<div class="col-md-12">
											<label>Old Password</label>
											<input type="password" placeholder="Old Password" class="form-control" name="old_password">
										</div>
										<div class="col-md-12">
											<label>New Password</label>
											<input type="password" placeholder="New Password" class="form-control" name="password">
										</div>
										<div class="col-md-12">
											<label>Confirm Password</label>
											<input type="password" placeholder="Confirm Password" class="form-control" name="password_confirmation">
										</div>
										<div class="col-md-12 text-center">
											 <button type="submit">SAVE CHANGES</button>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
					
					{{-- <div id="cards" class="tab-pane fade in">
						<div class="col-md-12">
							<div class="col-md-6">
								<div class="card-entry">
									<div class="pull-right">
										<p><a href="#"><i class="fa fa-pencil"></i></a><a href="#"><i class="fa fa-times"></i></a></p>
									</div>
									<h3>XXXX XXXX XXXX 1234</h3>
									<p>Valid Thru 06/17</p>
									<div class="clearfix"></div>
									<div class="card-type">
										<p>Name On Card</p>
										<div class="pull-left">
											<h3>Lenore</h3>
										</div>
										<div class="pull-right">
											<img src="assets/images/card/card.jpg" alt="cruise">
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="card-entry">
									<div class="pull-right">
										<p><a href="#"><i class="fa fa-pencil"></i></a><a href="#"><i class="fa fa-times"></i></a></p>
									</div>
									<h3>XXXX XXXX XXXX 2345</h3>
									<p>Valid Thru 06/17</p>
									<div class="clearfix"></div>
									<div class="card-type">
										<p>Name On Card</p>
										<div class="pull-left">
											<h3>Lenore</h3>
										</div>
										<div class="pull-right">
											<img src="assets/images/card/card.jpg" alt="cruise">
										</div>
									</div>
								</div>
							</div>
							<div class="clearfix"></div>
							<div class="col-md-6">
								<div class="card-entry primary-card">
									<div class="pull-left">
										<span>Primary</span>
									</div>
									<div class="pull-right">
										<p><a href="#"><i class="fa fa-pencil"></i></a><a href="#"><i class="fa fa-times"></i></a></p>
									</div>
									<div class="clearfix"></div>
									<h3>XXXX XXXX XXXX 1234</h3>
									<p>Valid Thru 06/17</p>
									<div class="clearfix"></div>
									<div class="card-type">
										<p>Name On Card</p>
										<div class="pull-left">
											<h3>Lenore</h3>
										</div>
										<div class="pull-right">
											<img src="assets/images/card/card.jpg" alt="cruise">
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="user-add-card">
									<form >
										<input class="form-control" name="card-number" type="text" required placeholder="Card Number">
										<input class="form-control" name="cardholder-name" type="text" required placeholder="Cardholder Name">
										<div class="col-md-6 col-sm-6 col-xs-6 clear-padding">
											<input class="form-control" name="valid-month" type="text" required placeholder="Expiry Month">
										</div>
										<div class="col-md-6 col-sm-6 col-xs-6">
											<input class="form-control" name="valid-year" type="text" required placeholder="Expiry Year">
										</div>
										<div class="clearfix"></div>
										<div class="col-md-4 clear-padding">
											<input class="form-control" name="cvv" type="password" required placeholder="CVV">
										</div>
										<div class="clearfix"></div>
										<div>
											 <button type="submit">ADD CARD</button>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
					<div id="complaint" class="tab-pane fade in">
						<div class="col-md-12">
							<div class="recent-complaint">
								<h3>Service Requests</h3>
								<div class="complaint-tabs">
									<ul class="nav nav-tabs">
										<li class="active"><a data-toggle="tab" href="#active-complaint" class="text-center"><i class="fa fa-bolt"></i> Active (6)</a></li>
										<li><a data-toggle="tab" href="#resolved-complaint" class="text-center"><i class="fa fa-history"></i> Resolved (4)</a></li>	
									</ul>
								</div>
								<div class="tab-content">
									<div id="active-complaint" class="tab-pane fade in active">
										<p><a href="#"><span>Ticket #123456:</span> My last booking was failed but ammount has been dedicted from my account.</a></p>
										<p><a href="#"><span>Ticket #113443:</span> My last booking was failed but ammount has been dedicted from my account.</a></p>
										<p><a href="#"><span>Ticket #113443:</span> My last booking was failed but ammount has been dedicted from my account.</a></p>
										<p><a href="#"><span>Ticket #123456:</span> My last booking was failed but ammount has been dedicted from my account.</a></p>
										<p><a href="#"><span>Ticket #113443:</span> My last booking was failed but ammount has been dedicted from my account.</a></p>
										<p><a href="#"><span>Ticket #113443:</span> My last booking was failed but ammount has been dedicted from my account.</a></p>
									</div>
									<div id="resolved-complaint" class="tab-pane fade in">
										<p><a href="#"><span>Ticket #123456:</span> My last booking was failed but ammount has been dedicted from my account.</a></p>
										<p><a href="#"><span>Ticket #113443:</span> My last booking was failed but ammount has been dedicted from my account.</a></p>
										<p><a href="#"><span>Ticket #113443:</span> My last booking was failed but ammount has been dedicted from my account.</a></p>
										<p><a href="#"><span>Ticket #123456:</span> My last booking was failed but ammount has been dedicted from my account.</a></p>
									</div>
								</div>
								<h3>New Requests</h3>
								<div class="submit-complaint">
									<form >
										<div class="col-md-6 col-sm-6 col-xs-6">
											<label>Category</label>
											<select class="form-control" name="category">
												<option>Flight</option>
												<option>Hotel</option>
												<option>Cruise</option>
												<option>Holiday</option>
											</select>
										</div>
										<div class="col-md-6 col-sm-6 col-xs-6">
											<label>Sub Category</label>
											<select class="form-control" name="sub-category">
												<option>Flight</option>
												<option>Hotel</option>
												<option>Cruise</option>
												<option>Holiday</option>
											</select>
										</div>
										<div class="col-md-12">
											<label>Booking ID</label>
											<input type="text" class="form-control" name="booking-id" placeholder="e.g. CR12567">
										</div>
										<div class="col-md-12">
											<label>Subject</label>
											<input type="text" class="form-control" name="subject" placeholder="Problem Subject">
										</div>
										<div class="col-md-12">
											<label>Problem Description</label>
											<textarea class="form-control" rows="5" name="problem" placeholder="Your Issue"></textarea>
										</div>
										<div class="col-md-12 text-center">
											 <button type="submit">SUBMIT REQUEST</button>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div> --}}

				</div>
			</div>
		</div>
	</div>
	<!-- END: USER PROFILE -->
@endsection

@push('script')
<script type="text/javascript">
	function cancel(id) {
		Swal.fire({
			icon: 'question',
			title: 'Do you want to Cancel this Reservation?',
			showCancelButton: true,
			confirmButtonText: `Yes`,
			}).then((result) => {
			if (result.isConfirmed) {
				$("#loader").fadeIn();
				$("#btn"+id).hide();
				$("#update").hide();
				$.ajax({
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					url: base_url+'/cancel/'+id,
					contentType: "application/json",
					success: function(res) {
						//res=JSON.parse(JSON.stringify(res));
						$("#status"+id).html('<p class="failed"><i class="fa fa-times"></i>Cancelled</p>');
						if(res.status_code==400){
							Swal.fire(res.text, '', 'info')
						}else if(res.status_code=="E00027"){
							Swal.fire('Reservation Cancelled!', 'The reservation has been cancelled but payment refund failed. Contact with the King Parking support team!', 'error');
						}else if(res.status_code="I00001"){
							Swal.fire('Reservation Cancelled!', 'The reservation has been cancelled successfully and payment refunded to your account!', 'success');
						}
						$("#loader").fadeOut();
					},
					error: function(response) {
						Swal.fire('Cancellation failed', '', 'info')
						$("#loader").fadeOut();
					},
				});

			} else if (result.isDenied) {
				Swal.fire('Cancellation failed', '', 'info');
			}
		});
	}
	function cancelParking(id) {
		Swal.fire({
			icon: 'question',
			title: 'Do you want to Cancel this Reservation?',
			showCancelButton: true,
			confirmButtonText: `Yes`,
			}).then((result) => {
			if (result.isConfirmed) {
				$("#loader").fadeIn();
				$("#ownbtn"+id).hide();
				$("#update").hide();
				$.ajax({
					headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
					type: "POST",
					url: base_url+'/cancel-parking/'+id,
					contentType: "application/json",
					success: function(res) {
						//res=JSON.parse(JSON.stringify(res));
						$("#status"+id).html('<p class="failed"><i class="fa fa-times"></i>Cancelled</p>');
						if(res.status_code==400){
							Swal.fire(res.text, '', 'info')
						}else if(res.status_code=="E00027"){
							Swal.fire('Reservation Cancelled!', 'The reservation has been cancelled but payment refund failed. Contact with the King Parking support team!', 'error');
						}else if(res.status_code="I00001"){
							Swal.fire('Reservation Cancelled!', 'The reservation has been cancelled successfully and payment refunded to your account!', 'success');
						}
						$("#loader").fadeOut();
					},
					error: function(response) {
						Swal.fire('Cancellation failed', '', 'info')
						$("#loader").fadeOut();
					},
				});

			} else if (result.isDenied) {
				Swal.fire('Cancellation failed', '', 'info');
			}
		});
	}
	// $(function(){
 //        Swal.fire({
 //          icon: 'success',
 //          title: 'Reservation Successfull',
 //          text: 'View reservation detail in profile!',
 //          showCancelButton: false,
 //          confirmButtonText: `OK`,
 //        });
 //    });
</script>
@endpush