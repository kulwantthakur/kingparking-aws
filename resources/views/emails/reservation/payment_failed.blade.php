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
		@if($data['location']->country=="Canada")
			Please verify your payment information, post code, card code, No space on post code information to match your credit card Bank information before to proceed your payment.
		@else
			Please verify your payment information, zip code, card code to match your credit card Bank information before to proceed your payment.
		@endif
	</p>
	<p>Need Help? Contact us via:</p>
	<p><b>Phone: </b><a href="tel:+13059225334">+13059225334</a></p>
	<p><b>Email: </b><a href="mailto:Park@kingparking.us">Park@kingparking.us</p>
<p>Thank you for using King Parking Services</p>
</div>
@endcomponent
