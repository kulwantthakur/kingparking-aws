@extends('layouts.master')

@section('content')

<div class="row user-profile">
    <div class="container">
        <div class="col-md-2"></div>
        <div class="col-md-8 col-sm-12">
            <div class="user-personal-info">
                <h3 class="text-center">Update Reservation #: <span class="text-blue">{{ $res->reservation_number }}</span></h3><hr>
                @if(!empty($error_msg))
                    <h3 class="text-danger text-center">{{ $error_msg }}</h3>
                @elseif(!empty($res->canceled_at))
                    <h3 class="text-danger text-center">This reservation is already canceled.</h3>
{{--                @elseif(\Carbon\Carbon::parse($res->check_in)->isPast())--}}
{{--                    <h3 class="text-danger text-center">The reservation was for past dates.</h3>--}}
{{--                    <p class="text-center">From: {{ Helpers::getStringDate($res->check_in, "Y-m-d H:i:s") }} <br>To: {{ Helpers::getStringDate($res->check_out, "Y-m-d H:i:s") }}</p>--}}
                @else
                    <div class="booking-form row">	
                        <div class="col-md-6 col-sm-6">
                            <form id="form" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $res->id }}">
                                <div>
                                    <label>Check in</label>
                                    <input type="text" required="required" name="check_in" autocomplete="off" value="{{ Helpers::getStringDate($res->check_in, "Y-m-d H:i:s", "m-d-Y H:i:s") }}" class="form-control check_in_update" placeholder="DD/MM/YYYY">
                                </div>
                                <div>
                                    <label>Check out</label>
                                    <input type="text" required="required" name="check_out" autocomplete="off" value="{{ Helpers::getStringDate($res->check_out, "Y-m-d H:i:s", "m-d-Y H:i:s") }}" class="form-control check_out_update" placeholder="DD/MM/YYYY">
                                </div>
                                <div>
                                    <label>Name</label>
                                    <input type="text" required="required" name="name" autocomplete="off" value="{{ $res->user->full_name }}" class="form-control name" placeholder="Customer name">
                                </div>
                                <div>
                                    <button id="btn_aval" class="btn btn-primary">Check Availability</button>
                                </div>
                            </form>
                        </div>

                        <div class="col-lg-6">
                            <div class="mrg-top-30">
                                <h3>Calculations</h3>
                                <div id="msg">Check availability to see calculations</div>
                                <table class="table" id="table">
                                </table>
                                <div id="continue" class="hidden text-right"><hr> <button data-toggle="modal" data-target="#confirm" href="#" class="btn btn-primary">
                                    Continue
                                    <i aria-hidden="true" class="fa fa-angle-right"></i>
                                </button></div>
                            </div>
                        </div>
                        <div class="clearfix"></div><hr>
                        <div class="col-md-6 col-sm-12">
                            @if(!\Carbon\Carbon::parse($res->check_in)->isPast() && $res->canceled_at==NULL)
                                <a id="btn{{ $res->reservation_number }}" class="btn btn-danger btn-lg" onclick="cancel('{{ $res->reservation_number }}');" href="javascript:void(0);">Cancel Reservation</a><br>
                            @else
                                <p>Note: The reservation cannot be canceled after the check-in time has started.</p>
                            @endif
                        </div>
                        <div class="col-md-6 col-sm-12">Free cancellation of your reservation for a FULL REFUND any time up to and including your scheduled arrival date and time.</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="confirm" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <button type="button" data-dismiss="modal" aria-label="Close" class="close"><span aria-hidden="true">×</span></button>
                <div class="text-center">
                    <h2>Update Reservation # {{ $res->reservation_number }} </h2>
                </div>
                <div class="margin-left-8x margin-right-8x">
                    <div>
                        <div id="payment_info" class="text-info"></div>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>TYPE</th>
                                    <th>CARD NUMBER</th>
                                    <th>AMOUNT</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Credit Card</td>
                                    <td><span id="card"></span></td>
                                    <td><span id="amount"></span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between">
                        <div>
                            <button onclick="confirmUpdate(this);" type="button" class="btn btn-success"><span>
                                    Confirm Update
                                </span></button>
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
	$(function(){
		$("#btn_aval").attr('disabled', true);
		$(".check_in_update, .check_out_update, .name").change(function(){
			$("#btn_aval").attr('disabled', false);
		});
	});
	
	$("#form").submit(function( event ) {
		$("#btn_aval").attr('disabled', true);
		$("#table").empty();
		event.preventDefault();
		var formData = $("#form").serialize();
		$.ajax({
			headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
			type: "POST",
			url: "{{ route('reservation.parking.availability') }}",
			data : formData,
			success: function(res) {
				$("#msg").empty();
				if(res){
					confirmModal(res);
					$("#table").html(makeCalculation(res));
					$("#continue").removeClass('hidden');
				}
				$("#btn_aval").attr('disabled', false);
			},
			error: function(response) {
			},
		});
	});
	function confirmUpdate(el){
		$(el).attr('disabled', true).text('Updating...');
		setTimeout(function(){
			$.ajax({
				headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
				type: "POST",
				async: false,
				data : { id: '{{ $res->id }}' },
				url: "{{ route('reservation.parking.update') }}",
				success: function(res) {
					$("#msg").empty();
					if(res['status_code']==400){
						   toastr.error(res['text']);
					}else if(res['status_code']=="E00027"){
							toastr.error('The payment transaction error occured!');
					}else{
						//$('#confirm').modal('toggle');
						//toastr.success("Reservation updated successfully!");
						//console.log(res);
						window.location.href="{{ route('thank_you') }}";
					}
					$(el).attr('disabled', false).text('Confirm Update');
				},
				error: function(response) {
				},
			});
		}, 1000);
	}
	function confirmModal(res){
		$("#card").html(res['card_number']);
		$("#amount").html(res['pay_now'] + " USD");
		if(parseFloat(res['pay_now']) > 0){
			$("#payment_info").html("<div class='text-info'>The customer will be <span class='text-danger'>charged</span> as the following:</div>");
		}else{
			if(res['refundable']==true){
				$("#payment_info").html("The customer will get <span class='text-danger'>refund</span> as the following:");
			}else{
				$("#payment_info").html("Refund is only available for not started reservation.");
				$("#amount").html("0 USD");
			}
			
		}
	}
	function makeCalculation(res){
		var tbl_content=`<tr>
				<td>Number of days: `+res['number_of_days']+`</td>
					<td>
					(`+(res['days_difference']) +` difference)</td>
				</tr>
				<tr>
					<td>Subtotal(`+res['subtotal_difference']+`)</td> 
					<td>$`+res['sub_total']+`</td>
				</tr>
				<tr>
					<th>Grand Total</th> 
					<th>$`+(res['grand_total']) +`</th>
				</tr> 
				<tr>
					<th>Pay Now</th> 
					<th class="text-danger">`+res['pay_now']+` USD</th>
				</tr>
				<tr>
					<th>Due at location</th> 
					<th class="text-danger">$`+res['due_at_location']+`</th>
				</tr>`;
		return tbl_content;
	}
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
			        	$("#status"+id).html('<p class="failed"><i class="fa fa-times"></i>Cancelled</p>');
			        	if(res.status_code==400){
			        		text=res.text;
			        		desc='';
			        		icon='info';
			        	}else if(res.status_code=="E00027"){
			        		text='Reservation Cancelled!';
			        		desc='The reservation has been cancelled successfully and the refund amount will be transferred to you within 3 to 5 business days.';
			        		icon='error';
			        	}else if(res.status_code="I00001"){
			        		text='Reservation Cancelled!';
			        		desc='The reservation has been cancelled successfully and the refund amount will be transferred to you within 3 to 5 business days.';
			        		icon='success';
			        	}
			        	Swal.fire(text, desc, icon).then(function() {
                  	  window.location.href ="{{ url('') }}";
                	})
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