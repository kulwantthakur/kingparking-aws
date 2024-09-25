<!-- START: MODIFY SEARCH -->
<div class="row modify-search modify-flight">
	<div class="container clear-padding">
		<input type="hidden" name="location_id" id="location_id">
		<input type="hidden" name="go_to" id="go_to">
		<input type="hidden" name="api_location" id="api_location">
		<form method="GET" action="{{ url('reservation') }}" id="changeform">
			<div class="col-md-2 col-sm-12 col-xs-12">
				<div class="form-gp">
					<label>Departure Airport</label>
					<select name="location" class="selectpicker" id="location" data-live-search="true">
						@foreach($airports as $ap)
						<option @if(Request::get('location')==$ap->id || Request::segment(1)==$ap->slug) {{ "selected" }} @endif value="{{ $ap->id }}">{{ $ap->name }}</option>
						@endforeach
					</select>
				</div>
			</div>
			
			{{-- <div class="col-md-3 col-sm-6 col-xs-6">
				<div class="form-gp">
					<label>Check in</label>
					<div class="input-group">
						<input type="text" required name="check_in" autocomplete="off" value="{{ Helpers::formatDate(Request::query('check_in')) }}" class="form-control" id="parking_check_in" placeholder="DD/MM/YYYY">
						<span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
					</div>
				</div>
			</div>
			
			<div class="col-md-3 col-sm-6 col-xs-6">
				<div class="form-gp">
					<label>Check out</label>
					<div class="input-group">
						<input type="text" required name="check_out" autocomplete="off" value="{{ Helpers::formatDate(Request::query('check_out')) }}" class="form-control" id="parking_check_out" placeholder="DD/MM/YYYY">
						<span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
					</div>
				</div>
			</div> --}}

			<div class="col-md-2 col-sm-6 col-xs-6 sm-pa-right">
				<label>Check In Date</label>
				<div class="input-group">
					<input type="text" required name="check_in_date" autocomplete="off" value="{{ Helpers::formatDate(Request::query('check_in_date')) }}" class="form-control" id="parking_check_in_date" placeholder="MM/DD/YYYY">
					<span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
				</div>
				<span class="error-message" id="error-parking_check_in_date" style="color: red; display: none;">This field is required.</span>
			</div>
			  
			  <div class="col-md-2 col-sm-6 col-xs-6 sm-pa-left">
				<label>Check In Time</label>
				<div class="input-group">
					<select name="check_in_time" required id="parking_check_in_time" class="form-control" placeholder="hh:mm A">
						<option value="">hh:mm A</option>
						<option value="12:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '12:00 AM' ? 'selected' : '' }}>12:00 AM</option>
						<option value="12:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '12:30 AM' ? 'selected' : '' }}>12:30 AM</option>
						<option value="01:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '01:00 AM' ? 'selected' : '' }}>1:00 AM</option>
						<option value="01:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '01:30 AM' ? 'selected' : '' }}>1:30 AM</option>
						<option value="02:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '02:00 AM' ? 'selected' : '' }}>2:00 AM</option>
						<option value="02:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '02:30 AM' ? 'selected' : '' }}>2:30 AM</option>
						<option value="03:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '03:00 AM' ? 'selected' : '' }}>3:00 AM</option>
						<option value="03:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '03:30 AM' ? 'selected' : '' }}>3:30 AM</option>
						<option value="04:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '04:00 AM' ? 'selected' : '' }}>4:00 AM</option>
						<option value="04:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '04:30 AM' ? 'selected' : '' }}>4:30 AM</option>
						<option value="05:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '05:00 AM' ? 'selected' : '' }}>5:00 AM</option>
						<option value="05:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '05:30 AM' ? 'selected' : '' }}>5:30 AM</option>
						<option value="06:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '06:00 AM' ? 'selected' : '' }}>6:00 AM</option>
						<option value="06:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '06:30 AM' ? 'selected' : '' }}>6:30 AM</option>
						<option value="07:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '07:00 AM' ? 'selected' : '' }}>7:00 AM</option>
						<option value="07:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '07:30 AM' ? 'selected' : '' }}>7:30 AM</option>
						<option value="08:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '08:00 AM' ? 'selected' : '' }}>8:00 AM</option>
						<option value="08:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '08:30 AM' ? 'selected' : '' }}>8:30 AM</option>
						<option value="09:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '09:00 AM' ? 'selected' : '' }}>9:00 AM</option>
						<option value="09:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '09:30 AM' ? 'selected' : '' }}>9:30 AM</option>
						<option value="10:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '10:00 AM' ? 'selected' : '' }}>10:00 AM</option>
						<option value="10:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '10:30 AM' ? 'selected' : '' }}>10:30 AM</option>
						<option value="11:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '11:00 AM' ? 'selected' : '' }}>11:00 AM</option>
						<option value="11:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '11:30 AM' ? 'selected' : '' }}>11:30 AM</option>
						<option value="12:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '12:00 PM' ? 'selected' : '' }}>12:00 PM</option>
						<option value="12:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '12:30 PM' ? 'selected' : '' }}>12:30 PM</option>
						<option value="01:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '01:00 PM' ? 'selected' : '' }}>1:00 PM</option>
						<option value="01:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '01:30 PM' ? 'selected' : '' }}>1:30 PM</option>
						<option value="02:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '02:00 PM' ? 'selected' : '' }}>2:00 PM</option>
						<option value="02:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '02:30 PM' ? 'selected' : '' }}>2:30 PM</option>
						<option value="03:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '03:00 PM' ? 'selected' : '' }}>3:00 PM</option>
						<option value="03:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '03:30 PM' ? 'selected' : '' }}>3:30 PM</option>
						<option value="04:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '04:00 PM' ? 'selected' : '' }}>4:00 PM</option>
						<option value="04:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '04:30 PM' ? 'selected' : '' }}>4:30 PM</option>
						<option value="05:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '05:00 PM' ? 'selected' : '' }}>5:00 PM</option>
						<option value="05:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '05:30 PM' ? 'selected' : '' }}>5:30 PM</option>
						<option value="06:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '06:00 PM' ? 'selected' : '' }}>6:00 PM</option>
						<option value="06:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '06:30 PM' ? 'selected' : '' }}>6:30 PM</option>
						<option value="07:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '07:00 PM' ? 'selected' : '' }}>7:00 PM</option>
						<option value="07:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '07:30 PM' ? 'selected' : '' }}>7:30 PM</option>
						<option value="08:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '08:00 PM' ? 'selected' : '' }}>8:00 PM</option>
						<option value="08:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '08:30 PM' ? 'selected' : '' }}>8:30 PM</option>
						<option value="09:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '09:00 PM' ? 'selected' : '' }}>9:00 PM</option>
						<option value="09:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '09:30 PM' ? 'selected' : '' }}>9:30 PM</option>
						<option value="10:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '10:00 PM' ? 'selected' : '' }}>10:00 PM</option>
						<option value="10:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '10:30 PM' ? 'selected' : '' }}>10:30 PM</option>
						<option value="11:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '11:00 PM' ? 'selected' : '' }}>11:00 PM</option>
						<option value="11:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '11:30 PM' ? 'selected' : '' }}>11:30 PM</option>
					</select>
					<span class="input-group-addon"><i class="fa fa-clock-o fa-fw"></i></span>
				</div>
			  </div>
			  
			  <div class="col-md-2 col-sm-6 col-xs-6 sm-pa-right">
				<label>Check Out Date</label>
				<div class="input-group">
				  <input type="text" required name="check_out_date" autocomplete="off" value="{{ Helpers::formatDate(Request::query('check_out_date')) }}" class="form-control" id="parking_check_out_date" placeholder="MM/DD/YYYY">
				  <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
				</div>
				<span class="error-message" id="error-parking_check_out_date" style="color: red; display: none;">This field is required.</span>
			  </div>
			  
			  <div class="col-md-2 col-sm-6 col-xs-6 sm-pa-left">
				<label>Check Out Time</label>
				<div class="input-group">
					<select name="check_out_time" required id="parking_check_out_time" class="form-control" placeholder="hh:mm A">
						<option value="" >hh:mm A</option>
						<option value="12:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '12:00 AM' ? 'selected' : '' }}>12:00 AM</option>
						<option value="12:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '12:30 AM' ? 'selected' : '' }}>12:30 AM</option>
						<option value="01:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '01:00 AM' ? 'selected' : '' }}>1:00 AM</option>
						<option value="01:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '01:30 AM' ? 'selected' : '' }}>1:30 AM</option>
						<option value="02:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '02:00 AM' ? 'selected' : '' }}>2:00 AM</option>
						<option value="02:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '02:30 AM' ? 'selected' : '' }}>2:30 AM</option>
						<option value="03:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '03:00 AM' ? 'selected' : '' }}>3:00 AM</option>
						<option value="03:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '03:30 AM' ? 'selected' : '' }}>3:30 AM</option>
						<option value="04:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '04:00 AM' ? 'selected' : '' }}>4:00 AM</option>
						<option value="04:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '04:30 AM' ? 'selected' : '' }}>4:30 AM</option>
						<option value="05:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '05:00 AM' ? 'selected' : '' }}>5:00 AM</option>
						<option value="05:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '05:30 AM' ? 'selected' : '' }}>5:30 AM</option>
						<option value="06:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '06:00 AM' ? 'selected' : '' }}>6:00 AM</option>
						<option value="06:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '06:30 AM' ? 'selected' : '' }}>6:30 AM</option>
						<option value="07:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '07:00 AM' ? 'selected' : '' }}>7:00 AM</option>
						<option value="07:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '07:30 AM' ? 'selected' : '' }}>7:30 AM</option>
						<option value="08:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '08:00 AM' ? 'selected' : '' }}>8:00 AM</option>
						<option value="08:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '08:30 AM' ? 'selected' : '' }}>8:30 AM</option>
						<option value="09:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '09:00 AM' ? 'selected' : '' }}>9:00 AM</option>
						<option value="09:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '09:30 AM' ? 'selected' : '' }}>9:30 AM</option>
						<option value="10:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '10:00 AM' ? 'selected' : '' }}>10:00 AM</option>
						<option value="10:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '10:30 AM' ? 'selected' : '' }}>10:30 AM</option>
						<option value="11:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '11:00 AM' ? 'selected' : '' }}>11:00 AM</option>
						<option value="11:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '11:30 AM' ? 'selected' : '' }}>11:30 AM</option>
						<option value="12:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '12:00 PM' ? 'selected' : '' }}>12:00 PM</option>
						<option value="12:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '12:30 PM' ? 'selected' : '' }}>12:30 PM</option>
						<option value="01:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '01:00 PM' ? 'selected' : '' }}>1:00 PM</option>
						<option value="01:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '01:30 PM' ? 'selected' : '' }}>1:30 PM</option>
						<option value="02:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '02:00 PM' ? 'selected' : '' }}>2:00 PM</option>
						<option value="02:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '02:30 PM' ? 'selected' : '' }}>2:30 PM</option>
						<option value="03:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '03:00 PM' ? 'selected' : '' }}>3:00 PM</option>
						<option value="03:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '03:30 PM' ? 'selected' : '' }}>3:30 PM</option>
						<option value="04:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '04:00 PM' ? 'selected' : '' }}>4:00 PM</option>
						<option value="04:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '04:30 PM' ? 'selected' : '' }}>4:30 PM</option>
						<option value="05:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '05:00 PM' ? 'selected' : '' }}>5:00 PM</option>
						<option value="05:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '05:30 PM' ? 'selected' : '' }}>5:30 PM</option>
						<option value="06:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '06:00 PM' ? 'selected' : '' }}>6:00 PM</option>
						<option value="06:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '06:30 PM' ? 'selected' : '' }}>6:30 PM</option>
						<option value="07:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '07:00 PM' ? 'selected' : '' }}>7:00 PM</option>
						<option value="07:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '07:30 PM' ? 'selected' : '' }}>7:30 PM</option>
						<option value="08:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '08:00 PM' ? 'selected' : '' }}>8:00 PM</option>
						<option value="08:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '08:30 PM' ? 'selected' : '' }}>8:30 PM</option>
						<option value="09:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '09:00 PM' ? 'selected' : '' }}>9:00 PM</option>
						<option value="09:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '09:30 PM' ? 'selected' : '' }}>9:30 PM</option>
						<option value="10:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '10:00 PM' ? 'selected' : '' }}>10:00 PM</option>
						<option value="10:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '10:30 PM' ? 'selected' : '' }}>10:30 PM</option>
						<option value="11:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '11:00 PM' ? 'selected' : '' }}>11:00 PM</option>
						<option value="11:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '11:30 PM' ? 'selected' : '' }}>11:30 PM</option>
					</select>
					<span class="input-group-addon"><i class="fa fa-clock-o fa-fw"></i></span>
				</div>
			  </div>
			
			{{-- @if(Request::get('type')!="room")
			<div class="col-md-2 col-sm-6 col-xs-3">
				<div class="form-gp">
					<label>Spots</label>
					<select class="selectpicker" name="spots" id="spots">
						@for($i=1; $i<6; $i++)
						<option @if(Request::get('spots')==$i) {{ 'selected' }} @endif value="{{ $i }}">{{ $i }}</option>
						@endfor
					</select>
				</div>
			</div>
			@else
			<div class="col-md-1 col-sm-6 col-xs-3">
				<div class="form-gp">
					<label>Rooms</label>
					<select class="selectpicker" name="room" id="room">
						@for($i=1; $i<6; $i++)
						<option @if(Request::get('room')==$i) {{ 'selected' }} @endif value="{{ $i }}">{{ $i }}</option>
						@endfor
					</select>
				</div>
			</div>
			<div class="col-md-1 col-sm-6 col-xs-3">
				<label>Guests</label><br>
				<select class="selectpicker" name="guests" id="guests">
					@for($i=1; $i<5; $i++)
					<option @if(Request::get('guests')==$i) {{ 'selected' }} @endif value="{{ $i }}">{{ $i }}</option>
					@endfor
				</select>
			</div>
			@endif --}}
			
			<input type="hidden" name="cruise" value="{{ $airport->cruise }}">
			<input type="hidden" name="type" id="type" value="{{ Request::get('type')==""? "parking" : Request::get('type') }}">
			
			<div class="col-md-2 col-sm-12 col-xs-12">
				<div class="form-gp">
					<button type="submit" id="modifySearch" class="modify-search-button btn transition-effect">SEARCH</button>
				</div>
			</div>
		</form>
	</div>
</div>
<!-- END: MODIFY SEARCH -->
<script type="text/javascript">  
	function validateDatePickers(formId, datePickerIds) {
		const form = document.getElementById(formId);
		let valid = true;

		datePickerIds.forEach(function (id) {
			const datePicker = form.querySelector(`#${id}`);
			const errorMessage = document.getElementById('error-' + id);

			if (!datePicker.value) {
				errorMessage.style.display = 'inline';
				valid = false;
			} else {
				errorMessage.style.display = 'none';
			}
		});

		return valid;
	}

	document.getElementById('changeform').addEventListener('submit', function (event) {
		const datePickerIds = ['parking_check_in_date', 'parking_check_out_date',];
		if (!validateDatePickers('changeform', datePickerIds)) {
			event.preventDefault(); // Prevent form submission if validation fails
		}
	});
</script>