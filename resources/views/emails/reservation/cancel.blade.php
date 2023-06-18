@component('mail::message')
<style>
	.inner-body{
		-premailer-width: 570px;
		width: 700px !important;
	}
</style>
@php 
$res=$data['reservation'];
$res_data=$data['res_data'];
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
	<p><b>Location: </b> {{ $location->address.', '.$location->city.', '.$location->state->name.', '.$location->zip_code.', '.$location->country->name  }} </p>
	<p><b><span style="text-transform: capitalize;">{{ $res_data->history[0]->dates[0]->type_type }}</span> Type:</b> {{ $res_data->history[0]->dates[0]->type->name }}</p>
	@if($res_data->history[0]->dates[0]->type_type=="parking")
	<p><b>Number of parking spaces:</b> {{ $res_data->history[0]->dates[0]->number_of_units }} </p>
	@else
	<p><b>Number of rooms:</b> {{ $res_data->history[0]->dates[0]->number_of_units }} </p>
	@endif
	<p><b>Number of booking days:</b> {{ \Carbon\Carbon::parse($res->check_in)->diffInDays($res->check_out) + 1 }} days </p>
	<p><b>Check in: </b> {{ Helpers::getStringDate($res->check_in, 'Y-m-d H:i:s', 'd M Y h:i a') }}</p>
	<p><b>Check out: </b> {{ Helpers::getStringDate($res->check_out, 'Y-m-d H:i:s', 'd M Y h:i a') }}</p>
	<p><b>Location phone: </b> {{ $location->phone }}</p>
	@php
	$currency=Helpers::getCurrency($location->currency->code); @endphp
	<table width="100%">
		<tbody>
		<tr>
			<th>
				Subtotal
			</th>
			<td>{{ $currency."".$res_data->history[0]->subtotal }}</td>
		</tr>
		<tr>
			<th>
				Total Fees
			</th>
			<td>{{ $currency."".($res_data->history[0]->total_fees + Helpers::getServiceFee($location->currency->code)) }}</td>
		</tr>
		<tr>
			<th>
			   Total Taxes
			</th>
			<td>{{ $currency."".$res_data->history[0]->total_tax }}</td>
		</tr>              
	</tbody>
</table>
<hr>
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
<p><b>Customer name: </b> {{ $data['res_data']->history[0]->reserved_for }}</p>
<p><b>Customer email: </b> {{ $data['res_data']->history[0]->email }}</p>
<p><b>Customer phone: </b> {{ $data['res_data']->history[0]->phone }}</p>
<hr>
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
<p>Free cancellation of your reservation for a FULL REFUND any time up to and including your scheduled arrival date and time. If credits were used for some or all of your reservation that amount will be refunded in the same form. We will not accept any cancellation after the scheduled arrival date and time. You may cancel your reservation by following the procedures described on the website
</p>
<h4>Special Conditions</h4>
<p>{!! $location->special_conditions !!}</p>
<h4>Additional Details</h4>
<p>{!! $location->description !!}</p>
<p>Thank you for using King Parking Services</p>
</div>
@endcomponent
