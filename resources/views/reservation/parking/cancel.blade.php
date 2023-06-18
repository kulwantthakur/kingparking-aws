@extends('layouts.master')

@section('content')

<!-- START: USER PROFILE -->
	<div class="row user-profile">
		<div class="container">
			<div class="col-md-12 col-sm-10">
				<div class="tab-content">
					<div id="booking" class="tab-pane fade in active">
						<div class="clearfix"></div>
						<div class="col-md-12">
							<h3>Your Reservation Detail </h3><hr>
							<div class="item-entry">
								<span>Reservation #: {{ $res->reservation_number }}</span>
								<div class="item-content">
									<div class="item-body">
										<div class="col-md-2 col-sm-2 clear-padding text-center">
											<img src="{{ asset('assets/images/location')."/".$res->ownLocation->image }}" alt="image">
										</div>
										<div class="col-md-4 col-sm-4">
											<h4>{{ $res->ownLocation->name }}</h4>
											<p>Check In: {{ Helpers::getStringDate($res->check_in) }} </p>
											<p>Check Out: {{ Helpers::getStringDate($res->check_out) }} </p>
											<p>Booking Type: <i style="text-transform: capitalize;">{{ $res->type }}</i> </p>
										</div>
										<div class="col-md-2 col-sm-2" id="status{{ $res->reservation_number }}">
											@if($res->status)
											<p class="confirmed"><i class="fa fa-check"></i>Confirmed</p>
											@else
											<p class="failed"><i class="fa fa-times"></i>Cancelled</p>
											@endif
										</div>
										<div class="col-md-4 col-sm-4">
											<div class="pull-right">
											@if(!\Carbon\Carbon::parse($res->check_in)->isPast() && $res->status)
											<a id="btn{{ $res->reservation_number }}" class="btn-primary" onclick="cancel('{{ $res->reservation_number }}');" href="javascript:void(0);">Cancel</a>
											@endif
											{{-- <a class="btn-success" href="{{ url('edit')."/".$res->reservation_number }}">Update</a> --}}
											</div>
										</div>
									</div>
									<div class="item-footer">
										<p><strong>Reservation Date: {{ Helpers::getStringDate($res->created_at) }}</strong>
											<strong class="pull-right">
												Already Paid: {{ Helpers::getCurrency($res->currency_code)."".$res->paid }}<br>
												Order Total: {{ Helpers::getCurrency($res->currency_code)."".$res->total_price }}
											</strong></p>
									</div>
									<div class="clearfix"></div>
								</div>
							</div>
						</div>
					</div>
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
</script>
@endpush