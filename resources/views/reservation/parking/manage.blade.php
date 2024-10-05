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
				<?php
					$from_time = Helpers::getStringDate($res->check_in, 'Y-m-d H:i:s', 'h:i A');
					$to_time = Helpers::getStringDate($res->check_out, 'Y-m-d H:i:s', 'h:i A')
				?>
                    <div class="booking-form row">	
                        <div class="col-md-6 col-sm-6">
                            <form id="form" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $res->id }}">
                                <div>
									<label>Check in date</label>
									<input type="text" required name="check_in_date" autocomplete="off" value="{{ Helpers::getStringDate($res->check_in, 'Y-m-d H:i:s', 'm-d-Y') }}" class="form-control check_in_date" id="check_in_date" placeholder="MM/DD/YYYY">
                                </div>
								<div>
									<label>Check in time</label>
									<select name="check_in_time" required id="check_in_time" class="form-control check_in_time" placeholder="hh:mm A">
										<option value="">hh:mm A</option>
										<option value="12:00 AM" {{ old('check_in_time', $from_time) == '12:00 AM' ? 'selected' : '' }}>12:00 AM</option>
										<option value="12:30 AM" {{ old('check_in_time', $from_time) == '12:30 AM' ? 'selected' : '' }}>12:30 AM</option>
										<option value="01:00 AM" {{ old('check_in_time', $from_time) == '01:00 AM' ? 'selected' : '' }}>1:00 AM</option>
										<option value="01:30 AM" {{ old('check_in_time', $from_time) == '01:30 AM' ? 'selected' : '' }}>1:30 AM</option>
										<option value="02:00 AM" {{ old('check_in_time', $from_time) == '02:00 AM' ? 'selected' : '' }}>2:00 AM</option>
										<option value="02:30 AM" {{ old('check_in_time', $from_time) == '02:30 AM' ? 'selected' : '' }}>2:30 AM</option>
										<option value="03:00 AM" {{ old('check_in_time', $from_time) == '03:00 AM' ? 'selected' : '' }}>3:00 AM</option>
										<option value="03:30 AM" {{ old('check_in_time', $from_time) == '03:30 AM' ? 'selected' : '' }}>3:30 AM</option>
										<option value="04:00 AM" {{ old('check_in_time', $from_time) == '04:00 AM' ? 'selected' : '' }}>4:00 AM</option>
										<option value="04:30 AM" {{ old('check_in_time', $from_time) == '04:30 AM' ? 'selected' : '' }}>4:30 AM</option>
										<option value="05:00 AM" {{ old('check_in_time', $from_time) == '05:00 AM' ? 'selected' : '' }}>5:00 AM</option>
										<option value="05:30 AM" {{ old('check_in_time', $from_time) == '05:30 AM' ? 'selected' : '' }}>5:30 AM</option>
										<option value="06:00 AM" {{ old('check_in_time', $from_time) == '06:00 AM' ? 'selected' : '' }}>6:00 AM</option>
										<option value="06:30 AM" {{ old('check_in_time', $from_time) == '06:30 AM' ? 'selected' : '' }}>6:30 AM</option>
										<option value="07:00 AM" {{ old('check_in_time', $from_time) == '07:00 AM' ? 'selected' : '' }}>7:00 AM</option>
										<option value="07:30 AM" {{ old('check_in_time', $from_time) == '07:30 AM' ? 'selected' : '' }}>7:30 AM</option>
										<option value="08:00 AM" {{ old('check_in_time', $from_time) == '08:00 AM' ? 'selected' : '' }}>8:00 AM</option>
										<option value="08:30 AM" {{ old('check_in_time', $from_time) == '08:30 AM' ? 'selected' : '' }}>8:30 AM</option>
										<option value="09:00 AM" {{ old('check_in_time', $from_time) == '09:00 AM' ? 'selected' : '' }}>9:00 AM</option>
										<option value="09:30 AM" {{ old('check_in_time', $from_time) == '09:30 AM' ? 'selected' : '' }}>9:30 AM</option>
										<option value="10:00 AM" {{ old('check_in_time', $from_time) == '10:00 AM' ? 'selected' : '' }}>10:00 AM</option>
										<option value="10:30 AM" {{ old('check_in_time', $from_time) == '10:30 AM' ? 'selected' : '' }}>10:30 AM</option>
										<option value="11:00 AM" {{ old('check_in_time', $from_time) == '11:00 AM' ? 'selected' : '' }}>11:00 AM</option>
										<option value="11:30 AM" {{ old('check_in_time', $from_time) == '11:30 AM' ? 'selected' : '' }}>11:30 AM</option>
										<option value="12:00 PM" {{ old('check_in_time', $from_time) == '12:00 PM' ? 'selected' : '' }}>12:00 PM</option>
										<option value="12:30 PM" {{ old('check_in_time', $from_time) == '12:30 PM' ? 'selected' : '' }}>12:30 PM</option>
										<option value="01:00 PM" {{ old('check_in_time', $from_time) == '01:00 PM' ? 'selected' : '' }}>1:00 PM</option>
										<option value="01:30 PM" {{ old('check_in_time', $from_time) == '01:30 PM' ? 'selected' : '' }}>1:30 PM</option>
										<option value="02:00 PM" {{ old('check_in_time', $from_time) == '02:00 PM' ? 'selected' : '' }}>2:00 PM</option>
										<option value="02:30 PM" {{ old('check_in_time', $from_time) == '02:30 PM' ? 'selected' : '' }}>2:30 PM</option>
										<option value="03:00 PM" {{ old('check_in_time', $from_time) == '03:00 PM' ? 'selected' : '' }}>3:00 PM</option>
										<option value="03:30 PM" {{ old('check_in_time', $from_time) == '03:30 PM' ? 'selected' : '' }}>3:30 PM</option>
										<option value="04:00 PM" {{ old('check_in_time', $from_time) == '04:00 PM' ? 'selected' : '' }}>4:00 PM</option>
										<option value="04:30 PM" {{ old('check_in_time', $from_time) == '04:30 PM' ? 'selected' : '' }}>4:30 PM</option>
										<option value="05:00 PM" {{ old('check_in_time', $from_time) == '05:00 PM' ? 'selected' : '' }}>5:00 PM</option>
										<option value="05:30 PM" {{ old('check_in_time', $from_time) == '05:30 PM' ? 'selected' : '' }}>5:30 PM</option>
										<option value="06:00 PM" {{ old('check_in_time', $from_time) == '06:00 PM' ? 'selected' : '' }}>6:00 PM</option>
										<option value="06:30 PM" {{ old('check_in_time', $from_time) == '06:30 PM' ? 'selected' : '' }}>6:30 PM</option>
										<option value="07:00 PM" {{ old('check_in_time', $from_time) == '07:00 PM' ? 'selected' : '' }}>7:00 PM</option>
										<option value="07:30 PM" {{ old('check_in_time', $from_time) == '07:30 PM' ? 'selected' : '' }}>7:30 PM</option>
										<option value="08:00 PM" {{ old('check_in_time', $from_time) == '08:00 PM' ? 'selected' : '' }}>8:00 PM</option>
										<option value="08:30 PM" {{ old('check_in_time', $from_time) == '08:30 PM' ? 'selected' : '' }}>8:30 PM</option>
										<option value="09:00 PM" {{ old('check_in_time', $from_time) == '09:00 PM' ? 'selected' : '' }}>9:00 PM</option>
										<option value="09:30 PM" {{ old('check_in_time', $from_time) == '09:30 PM' ? 'selected' : '' }}>9:30 PM</option>
										<option value="10:00 PM" {{ old('check_in_time', $from_time) == '10:00 PM' ? 'selected' : '' }}>10:00 PM</option>
										<option value="10:30 PM" {{ old('check_in_time', $from_time) == '10:30 PM' ? 'selected' : '' }}>10:30 PM</option>
										<option value="11:00 PM" {{ old('check_in_time', $from_time) == '11:00 PM' ? 'selected' : '' }}>11:00 PM</option>
										<option value="11:30 PM" {{ old('check_in_time', $from_time) == '11:30 PM' ? 'selected' : '' }}>11:30 PM</option>
									</select>
								</div>
                                <div>
                                    <label>Check out date</label>
									<input type="text" name="check_out_date" autocomplete="off" value="{{ Helpers::getStringDate($res->check_out, 'Y-m-d H:i:s', 'm-d-Y') }}" class="form-control check_out_date" id="check_out_date" placeholder="MM/DD/YYYY">
                                </div>
								<div>
									<label>Check Out Time </label>
									<select name="check_out_time" required id="check_out_time" class="form-control check_out_time" placeholder="hh:mm A">
										<option value="" >hh:mm A</option>
										<option value="12:00 AM" {{ old('check_out_time', $to_time) == '12:00 AM' ? 'selected' : '' }}>12:00 AM</option>
										<option value="12:30 AM" {{ old('check_out_time', $to_time) == '12:30 AM' ? 'selected' : '' }}>12:30 AM</option>
										<option value="01:00 AM" {{ old('check_out_time', $to_time) == '01:00 AM' ? 'selected' : '' }}>1:00 AM</option>
										<option value="01:30 AM" {{ old('check_out_time', $to_time) == '01:30 AM' ? 'selected' : '' }}>1:30 AM</option>
										<option value="02:00 AM" {{ old('check_out_time', $to_time) == '02:00 AM' ? 'selected' : '' }}>2:00 AM</option>
										<option value="02:30 AM" {{ old('check_out_time', $to_time) == '02:30 AM' ? 'selected' : '' }}>2:30 AM</option>
										<option value="03:00 AM" {{ old('check_out_time', $to_time) == '03:00 AM' ? 'selected' : '' }}>3:00 AM</option>
										<option value="03:30 AM" {{ old('check_out_time', $to_time) == '03:30 AM' ? 'selected' : '' }}>3:30 AM</option>
										<option value="04:00 AM" {{ old('check_out_time', $to_time) == '04:00 AM' ? 'selected' : '' }}>4:00 AM</option>
										<option value="04:30 AM" {{ old('check_out_time', $to_time) == '04:30 AM' ? 'selected' : '' }}>4:30 AM</option>
										<option value="05:00 AM" {{ old('check_out_time', $to_time) == '05:00 AM' ? 'selected' : '' }}>5:00 AM</option>
										<option value="05:30 AM" {{ old('check_out_time', $to_time) == '05:30 AM' ? 'selected' : '' }}>5:30 AM</option>
										<option value="06:00 AM" {{ old('check_out_time', $to_time) == '06:00 AM' ? 'selected' : '' }}>6:00 AM</option>
										<option value="06:30 AM" {{ old('check_out_time', $to_time) == '06:30 AM' ? 'selected' : '' }}>6:30 AM</option>
										<option value="07:00 AM" {{ old('check_out_time', $to_time) == '07:00 AM' ? 'selected' : '' }}>7:00 AM</option>
										<option value="07:30 AM" {{ old('check_out_time', $to_time) == '07:30 AM' ? 'selected' : '' }}>7:30 AM</option>
										<option value="08:00 AM" {{ old('check_out_time', $to_time) == '08:00 AM' ? 'selected' : '' }}>8:00 AM</option>
										<option value="08:30 AM" {{ old('check_out_time', $to_time) == '08:30 AM' ? 'selected' : '' }}>8:30 AM</option>
										<option value="09:00 AM" {{ old('check_out_time', $to_time) == '09:00 AM' ? 'selected' : '' }}>9:00 AM</option>
										<option value="09:30 AM" {{ old('check_out_time', $to_time) == '09:30 AM' ? 'selected' : '' }}>9:30 AM</option>
										<option value="10:00 AM" {{ old('check_out_time', $to_time) == '10:00 AM' ? 'selected' : '' }}>10:00 AM</option>
										<option value="10:30 AM" {{ old('check_out_time', $to_time) == '10:30 AM' ? 'selected' : '' }}>10:30 AM</option>
										<option value="11:00 AM" {{ old('check_out_time', $to_time) == '11:00 AM' ? 'selected' : '' }}>11:00 AM</option>
										<option value="11:30 AM" {{ old('check_out_time', $to_time) == '11:30 AM' ? 'selected' : '' }}>11:30 AM</option>
										<option value="12:00 PM" {{ old('check_out_time', $to_time) == '12:00 PM' ? 'selected' : '' }}>12:00 PM</option>
										<option value="12:30 PM" {{ old('check_out_time', $to_time) == '12:30 PM' ? 'selected' : '' }}>12:30 PM</option>
										<option value="01:00 PM" {{ old('check_out_time', $to_time) == '01:00 PM' ? 'selected' : '' }}>1:00 PM</option>
										<option value="01:30 PM" {{ old('check_out_time', $to_time) == '01:30 PM' ? 'selected' : '' }}>1:30 PM</option>
										<option value="02:00 PM" {{ old('check_out_time', $to_time) == '02:00 PM' ? 'selected' : '' }}>2:00 PM</option>
										<option value="02:30 PM" {{ old('check_out_time', $to_time) == '02:30 PM' ? 'selected' : '' }}>2:30 PM</option>
										<option value="03:00 PM" {{ old('check_out_time', $to_time) == '03:00 PM' ? 'selected' : '' }}>3:00 PM</option>
										<option value="03:30 PM" {{ old('check_out_time', $to_time) == '03:30 PM' ? 'selected' : '' }}>3:30 PM</option>
										<option value="04:00 PM" {{ old('check_out_time', $to_time) == '04:00 PM' ? 'selected' : '' }}>4:00 PM</option>
										<option value="04:30 PM" {{ old('check_out_time', $to_time) == '04:30 PM' ? 'selected' : '' }}>4:30 PM</option>
										<option value="05:00 PM" {{ old('check_out_time', $to_time) == '05:00 PM' ? 'selected' : '' }}>5:00 PM</option>
										<option value="05:30 PM" {{ old('check_out_time', $to_time) == '05:30 PM' ? 'selected' : '' }}>5:30 PM</option>
										<option value="06:00 PM" {{ old('check_out_time', $to_time) == '06:00 PM' ? 'selected' : '' }}>6:00 PM</option>
										<option value="06:30 PM" {{ old('check_out_time', $to_time) == '06:30 PM' ? 'selected' : '' }}>6:30 PM</option>
										<option value="07:00 PM" {{ old('check_out_time', $to_time) == '07:00 PM' ? 'selected' : '' }}>7:00 PM</option>
										<option value="07:30 PM" {{ old('check_out_time', $to_time) == '07:30 PM' ? 'selected' : '' }}>7:30 PM</option>
										<option value="08:00 PM" {{ old('check_out_time', $to_time) == '08:00 PM' ? 'selected' : '' }}>8:00 PM</option>
										<option value="08:30 PM" {{ old('check_out_time', $to_time) == '08:30 PM' ? 'selected' : '' }}>8:30 PM</option>
										<option value="09:00 PM" {{ old('check_out_time', $to_time) == '09:00 PM' ? 'selected' : '' }}>9:00 PM</option>
										<option value="09:30 PM" {{ old('check_out_time', $to_time) == '09:30 PM' ? 'selected' : '' }}>9:30 PM</option>
										<option value="10:00 PM" {{ old('check_out_time', $to_time) == '10:00 PM' ? 'selected' : '' }}>10:00 PM</option>
										<option value="10:30 PM" {{ old('check_out_time', $to_time) == '10:30 PM' ? 'selected' : '' }}>10:30 PM</option>
										<option value="11:00 PM" {{ old('check_out_time', $to_time) == '11:00 PM' ? 'selected' : '' }}>11:00 PM</option>
										<option value="11:30 PM" {{ old('check_out_time', $to_time) == '11:30 PM' ? 'selected' : '' }}>11:30 PM</option>
									</select>
								</div>
                                <div>
                                    <label>Name</label>
                                    <input type="text" name="name" autocomplete="off" value="{{ $res->user->full_name }}" class="form-control name" placeholder="Customer name">
                                </div>
                                <div>
                                    <button id="btn_aval" class="btn btn-primary">Check Availability</button>
                                </div>
                            </form>
                        </div>

                        <div class="col-lg-6">
                            <div class="mrg-top-30">
                                <h3>Calculations</h3>
                                <div id="msg" class="text-danger">Check availability to see calculations</div>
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
		$(".check_in_date, .check_in_time , .check_out_date, .check_out_time, .name").change(function(){
			$("#btn_aval").attr('disabled', false);
		});
	});
	
	$("#form").submit(function( event ) {
		$("#btn_aval").attr('disabled', true);
		$("#table").empty();
		event.preventDefault();

		var checkInDate = $('#check_in_date').val();
        var checkInTime = $('#check_in_time').val();
		var checkOutDate = $('#check_out_date').val();
        var checkOutTime = $('#check_out_time').val();

		// Combine date and time into a single value
        var combinedCheckIn = checkInDate + ' ' + checkInTime;
        var combinedCheckOut = checkOutDate + ' ' + checkOutTime;
        // Set the combined value in the hidden input
        $('#check_in_date').val(combinedCheckIn);
		$('#check_out_date').val(combinedCheckOut);

		var formData = $("#form").serialize();
		$.ajax({
			headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
			type: "POST",
			url: "{{ route('reservation.parking.availability') }}",
			data : formData,
			success: function(res) {
				$("#msg").empty();
				if(res.status){
					confirmModal(res.data);
					$("#table").html(makeCalculation(res.data));
					$("#continue").removeClass('hidden');
				}else{
					$("#table").empty();
					$("#continue").addClass('hidden');
					$("#msg").html(res.message);
				}
				$("#btn_aval").attr('disabled', false);
			},
			error: function(response) {
			},
		});
		$('#check_in_date').val(checkInDate);
		$('#check_out_date').val(checkOutDate);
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