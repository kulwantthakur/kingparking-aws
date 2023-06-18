@component('mail::message')
<style>
	.inner-body{
		-premailer-width: 570px;
		width: 700px !important;
	}
</style>
<div style="margin: 0 auto; width: 100%;">
	<h3 style="padding: 15px; background: #ffebeb; color: #ff2e2e;">
		Payment Failed
	</h3>
	<p>
		Dear {{ $data['user']->first_name.' '.$data['user']->last_name }}, <br>
		Please verify your payment information, zip code, card code to match your credit card Bank information before to proceed your payment.
	</p>
<p>Thank you for using King Parking Services</p>
</div>
@endcomponent
