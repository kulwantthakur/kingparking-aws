@component('mail::message')
<style>
	.inner-body{
		-premailer-width: 570px;
		width: 700px !important;
	}
</style>
@php 
$res=$data['reservation'];
 @endphp
<div style="margin: 0 auto; width: 100%;">
	<div style="text-align: right;">
		<img style="overflow: auto; width: 190px;" src="{{ url('assets/images/powered_by.png') }}"/>
	</div>
	<h3 style="padding: 15px; background: #ffebeb; color: #ff2e2e;">
		Reservation Cancelled
		<span style="float: right;"> Res. No.: #{{ $res->reservation_number }} </span>
	</h3>
	<p><b>Parking Lot: </b> {{ $location->name  }} </p>
	<p><b>Location: </b> {{ $location->address.', '.$location->city.', '.$location->zip_code  }} </p>
	<p><b>Type:</b> Parking</p>
	<p><b>Number of booking days:</b> {{ \Carbon\Carbon::parse($res->check_in)->diffInDays($res->check_out) + 1 }} days </p>
	<p><b>Check in: </b> {{ Helpers::getStringDate($res->check_in, 'Y-m-d H:i:s', 'd M Y h:i a') }}</p>
	<p><b>Check out: </b> {{ Helpers::getStringDate($res->check_out, 'Y-m-d H:i:s', 'd M Y h:i a') }}</p>
	<p><b>Location phone: </b> {{ $location->phone_number }}</p>
<hr>
@php
	$currency=Helpers::getCurrency($res->currency_code); @endphp
<table width="100%">
	<tbody>
		<tr>
			<th>Already Paid:</th>
			<td>{{ $currency."".$res->paid }}</td>
		</tr>
		<tr>
			<th>Grand Total:</th>
			<td>{{ $currency."".$res->total_price }}</td>
		</tr>
		<tr>
			<th style="color: red;">Refund Amount({{ $data['card_number'] }}):</th>
			<td style="color: red;">{{ $currency."".$data['refund_amount'] }}</td>
		</tr>
	</tbody>
</table>
<hr>
<h4>Customer Info</h4>
<p><b>Customer name: </b> {{ $res->user->first_name." ".$res->user->last_name }}</p>
<p><b>Customer email: </b> {{ $res->user->email }}</p>
<p><b>Customer phone: </b> {{ $res->user->phone }}</p>
<hr>
<h4>Cancellation Policy</h4>
<p>Free cancellation of your reservation for a FULL REFUND any time up to and including your scheduled arrival date and time. If credits were used for some or all of your reservation that amount will be refunded in the same form. We will not accept any cancellation after the scheduled arrival date and time. You may cancel your reservation by following the procedures described on the website
</p>
<p>Thank you for using KingParking Services</p>
</div>
@endcomponent
