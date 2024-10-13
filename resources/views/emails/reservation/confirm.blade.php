@component('mail::message')
<style>
	.inner-body{
		-premailer-width: 570px;
		width: 700px !important;
	}
</style>
@php
if($data['action']=="create"){
	$res=Session::get('reservation');
}else{
	$res=Session::get('reservation_update');
}
 @endphp
<div style="margin: 0 auto; width: 100%;">
	<div style="text-align: right;">
		<img style="overflow: auto; width: 130px;" src="{{ url('assets/images/powered_by.png') }}"/>
	</div>
	<h3 style="padding: 15px; background: #4241ef; color: white;">
		King Parking Reservation @if($data['action']=="create") Detail @else Update @endif
		<span style="float: right;"> Res. No.: #{{ $data['reservation_number'] }} </span>
	</h3>
	<p><b>Parking Lot: </b> {{ $location->name  }} </p>
	<p><b>Location: </b> {{ $location->address.', '.$location->city.', '.$location->state->name.', '.$location->zip_code.', '.$location->country->name  }} </p>
	<p><b><span style="text-transform: capitalize;">{{ $res['type'] }}</span> Type:</b> {{ $res['type_name'] }}</p>
	<p><b>Number of booking days:</b> {{ $res['number_of_days'] }} days</p>
	<p><b>Payment Transaction ID: </b> {{ $data['transaction_id'] }}</p>
	<p><b>Check in: </b> {{ Helpers::getStringDate($res['from'], 'Y-m-d H:i:s', 'd M Y h:i a') }}</p>
	<p><b>Check out: </b> {{ Helpers::getStringDate($res['to'], 'Y-m-d H:i:s', 'd M Y h:i a') }}</p>
	<p><b>Location phone: </b> {{ $location->phone }}</p>
	@php
	$currency=Helpers::getCurrency($location->currency->code); @endphp
	<table width="100%">
		<tbody><tr>
			<th>
				Subtotal
			</th>
			<td>{{ $currency."".$data['sub_total'] }}</td>
		</tr>
		@if(isset($res['coupon']))
		<tr>
			<th style="color: green;">
				Coupon Code: {{ $res['coupon'] }}
			</th>
			<td style="color: green;">-{{ $currency . number_format($res['service_fee'] ?? 0, 2) }}</td>
		</tr>
		@endif
		@foreach($res['fees_details'] as $fee)
		@if($fee->id!=25)
		<tr>
			<th>
				{{ $fee->name }}
			</th>
			<td>
				{{ $currency."".$fee->total }}
			</td>
		</tr>
		@endif
		@endforeach
		<tr>
			<th>
				Service Fee
			</th>
			<td>{{ $currency . number_format($res['service_fee'] ?? 0, 2) }}</td>
		</tr>
		@if($res["taxes"]!=0)
		<tr>
			<th>
				Taxes
			</th>
			<td>{{ $currency."".$res["taxes"] }}</td>
		</tr>
		@endif
		<tr>
			<th style="color: #4241ef;">Due at Location:</th>
			<td style="color: #4241ef;">{{ $currency."".($res['due_at_location']) }}</td>
		</tr>
	</tbody>
</table>
<hr>
<table width="100%">
	<tbody>
		<tr>
			<th>Payment (xxxx-{{ substr($res['card_number'],-4) }}):</th>
			<td>{{ $currency."".$res['pay_now'] }}</td>
		</tr>
		@if( (float)$res['pay_now'] < 0)
		<tr>
			<th style="color: red;">Refund Amount:</th>
			<td style="color: red;">{{ "-".$currency."".str_replace("-", "", $res['pay_now']) }}</td>
		</tr>
		@else
		<tr>
			<th>Already Paid:</th>
			<td>{{ $currency."".$res['pay_now'] }}</td>
		</tr>
		@endif
		<tr>
			<th>Grand Total:</th>
			<td>{{ $currency."".$res['grand_total'] }}</td>
		</tr>                    
	</tbody>
</table>
<hr>
<h4>Customer Info</h4>
<p><b>Customer name: </b> {{ $data['name'] }}</p>
<p><b>Customer email: </b> {{ $data['email'] }}</p>
<p><b>Customer phone: </b> {{ $data['phone'] }}</p>
<hr>
<img style="overflow: auto; display: block; margin: 0 auto;" src="{{ url('/images/qr-codes/'.$data['reservation_number'].'.png') }}"/>

<h4>Shuttle Information</h4>
<p>{!! $location->shuttle_info_details !!}</p>
<h4>Cancellation Policy</h4>

@foreach($location->cancellation_policies as $cp)
@if($cp->type=="parking" && $res['type']=="parking")
<p>-Free cancellation {{ $cp->number_of_days }} day before the reservation starts.</p>
@elseif($cp->type=="room" && $res['type']=="room")
<p>-Free cancellation {{ $cp->number_of_days }} day before the reservation starts.</p>
@endif
@endforeach
<p>FULL REFUND if you cancel any time up to your scheduled arrival date and time. We will not accept any cancelation after the scheduled arrival date and time. please be sure to cancel in advance to qualify for a FULL REFUND. All cancelation must be made to <a href="{{ url('') }}">KingParking.us</a>. Not the parking facility.
</p>
<hr>
<p style="margin: 0 auto;"><b>To update/cancel reservation: </b>
	<a style="color: #4241ef;" href="{{ route('reservation.manage', ['id'=>base64_encode($data['reservation_number'])]) }}">Click Here</a>
</p>
<hr>
<h4>Special Conditions</h4>
<p>{!! $location->special_conditions !!}</p>
<h4>Additional Details</h4>
<p>{!! $location->description !!}</p>
<h4>Map Directions</h4>
<p>Direction to the parking facility, <a href="https://www.google.com/maps?q={{$location->latitude}},{{$location->longitude}}" target="_blank">Click Here</a>. For help with directions, please contact the parking facility at the phone number above</p>
<p>Thank you for using King Parking Services</p>
</div>
@endcomponent