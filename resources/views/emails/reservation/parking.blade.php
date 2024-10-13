@component('mail::message')
<style>
	.inner-body{
		-premailer-width: 570px;
		width: 700px !important;
	}
</style>
@php
if($data['action']=="create"){
	$res=Session::get('booking');
}else{
	$res=Session::get('booking_update');
}
 @endphp
<div style="margin: 0 auto; width: 100%;">
	@if($data['location_id']==243)
	<div style="text-align: right;">
		<h3 class="text-blue" style="text-align: right;color:#1d3baf;">Powered By: <br> Tropical Airport Parking</h3>
	</div>
	@endif
	<h3 style="padding: 15px; background: #4241ef; color: white;">
		King Parking Reservation @if($data['action']=="create") Detail @else Update @endif
		<span style="float: right;"> Res. No.: #{{ $data['reservation']['reservation_number'] }} </span>
	</h3>
	<p><b>Parking Lot: </b> {{ $data['location']['name']  }} </p>
	<p><b>Location: </b> {{ $data['location']['address']  }} </p>
	<p><b>Number of booking days:</b> {{ $res['number_of_days'] }} days</p>
	<p><b>Payment Transaction ID: </b> {{ $data['reservation']['transaction_id'] }}</p>
	<p><b>Check in: </b> {{ Helpers::getStringDate($res['from'], 'Y-m-d H:i:s', 'd M Y h:i a') }}</p>
	<p><b>Check out: </b> {{ Helpers::getStringDate($res['to'], 'Y-m-d H:i:s', 'd M Y h:i a') }}</p>
	<p><b>Location phone: </b> {{ $data['location']['phone_number'] }}</p>
	@php
	$currency= Helpers::getCurrency($data['location']['currency_code']); @endphp
	<table width="100%">
		<tbody><tr>
			<th>
				Subtotal
			</th>
			<td>{{ $currency."".$data['sub_total'] }}</td>
		</tr>
		@if(isset($data['coupon']))
		<tr>
			<th style="color: green;">
				Coupon Code: {{ $data['coupon']['coupon'] }}
			</th>
			<td style="color: green;">-{{ $currency . number_format($data['coupon']['price'] ?? 0, 2) }}</td>
		</tr>
		@endif
		<tr>
			<th>
				Service Fee
			</th>
			<td>{{ $currency . number_format($data['reservation']['service_fee'] ?? 0, 2) }}</td>
		</tr>
	</tbody>
</table>
<hr>
<table width="100%">
	<tbody>
		<tr>
			<th>Payment (xxxx-{{ substr($res['card_number'],-4) }}):</th>
			<td>{{ $currency."".$res['grand_total'] }}</td>
		</tr>
		@if((float)$data['pay_now'] < 0)
		<tr>
			<th style="color: red;">Refund Amount:</th>
			<td style="color: red;">{{ "-".$currency."".str_replace("-", "", $data['pay_now']) }}</td>
		</tr>
		@else
		<tr>
			<th>Already Paid:</th>
			<td>{{ $currency."".$res['grand_total'] }}</td>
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
<p><b>Plate Number: </b> {{ $data['reservation']['plate_number'] }}</p>
<p><b>Vehicle Model: </b> {{ $data['reservation']['vehicle_model'] }}</p>
<p><b>Vehicle Color: </b> {{ $data['reservation']['vehicle_color'] }}</p>
<hr>
<img style="overflow: auto; display: block; margin: 0 auto;" src="{{ url('/images/qr-codes/'.$data['reservation']['reservation_number'].'.png') }}"/>

<h4>Shuttle Information</h4>
<p>{!! $data['location']['shuttle_info_details'] !!}</p>
<h4>Cancellation Policy</h4>
<p>-Free cancellation 0 day before the reservation starts.</p>
<p>FULL REFUND if you cancel any time up to your scheduled arrival date and time. We will not accept any cancelation after the scheduled arrival date and time. please be sure to cancel in advance to qualify for a FULL REFUND. For cancellation email us at <a href="mailto:Park@kingparking.us">KingParking.us</a>
</p>
<hr>
<p style="margin: 0 auto;"><b>To update/cancel reservation: </b>
	<a style="color: #4241ef;" href="{{ route('reservation.manage-parking', ['id'=>base64_encode($data['reservation']['reservation_number'])]) }}">Click Here</a>
</p>
<hr>
<p>{!! $data['location']['description'] !!}</p>
<h4>Map Directions</h4>
<p>Direction to the parking facility, <a href="https://www.google.com/maps?q={{$data['location']['latitude']}},{{$data['location']['longitude']}}" target="_blank">Click Here</a>. For help with directions, please contact the parking facility at the phone number above</p>
<p>Thank you for using King Parking Services</p>
</div>
@endcomponent
