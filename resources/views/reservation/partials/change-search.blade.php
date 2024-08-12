<!-- START: MODIFY SEARCH -->
<div class="row modify-search modify-flight">
	<div class="container clear-padding">
		<input type="hidden" name="location_id" id="location_id">
		<input type="hidden" name="go_to" id="go_to">
		<input type="hidden" name="api_location" id="api_location">
		<form method="GET" action="{{ url('reservation') }}">
			<div class="col-md-2 col-sm-6 col-xs-6">
				<div class="form-gp">
					<label>Departure Airport</label>
					<select name="location" class="selectpicker" data-live-search="true">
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

			<div class="col-md-2 col-sm-6 col-xs-6">
				<label>Check In Date</label>
				<div class="input-group">
					<input type="text" required="required" name="check_in_date" autocomplete="off" value="{{ Helpers::formatDate(Request::query('check_in_date')) }}" class="form-control" id="parking_check_in_date" placeholder="MM/DD/YYYY">
					<span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
				</div>
			</div>
			  
			  <div class="col-md-2 col-sm-6 col-xs-6">
				<label>Check In Time</label>
				{{-- <div class="input-group">
				  <input type="text" required="required" name="check_in_time" autocomplete="off" value="{{ Helpers::formatDate(Request::query('check_in_time')) }}" class="form-control" id="parking_check_in_time" placeholder="hh:mm A">
				  <span class="input-group-addon"><i class="fa fa-clock-o fa-fw"></i></span>
				</div> --}}
				<div class="input-group">
					<select name="check_in_time" required id="parking_check_in_time" class="form-control" placeholder="hh:mm A">
						<option value="default" disabled>hh:mm A</option>
						<option value="12:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '12:00 AM' ? 'selected' : '' }}>12:00 AM</option>
						<option value="12:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '12:30 AM' ? 'selected' : '' }}>12:30 AM</option>
						<option value="1:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '1:00 AM' ? 'selected' : '' }}>1:00 AM</option>
						<option value="1:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '1:30 AM' ? 'selected' : '' }}>1:30 AM</option>
						<option value="2:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '2:00 AM' ? 'selected' : '' }}>2:00 AM</option>
						<option value="2:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '2:30 AM' ? 'selected' : '' }}>2:30 AM</option>
						<option value="3:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '3:00 AM' ? 'selected' : '' }}>3:00 AM</option>
						<option value="3:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '3:30 AM' ? 'selected' : '' }}>3:30 AM</option>
						<option value="4:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '4:00 AM' ? 'selected' : '' }}>4:00 AM</option>
						<option value="4:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '4:30 AM' ? 'selected' : '' }}>4:30 AM</option>
						<option value="5:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '5:00 AM' ? 'selected' : '' }}>5:00 AM</option>
						<option value="5:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '5:30 AM' ? 'selected' : '' }}>5:30 AM</option>
						<option value="6:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '6:00 AM' ? 'selected' : '' }}>6:00 AM</option>
						<option value="6:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '6:30 AM' ? 'selected' : '' }}>6:30 AM</option>
						<option value="7:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '7:00 AM' ? 'selected' : '' }}>7:00 AM</option>
						<option value="7:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '7:30 AM' ? 'selected' : '' }}>7:30 AM</option>
						<option value="8:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '8:00 AM' ? 'selected' : '' }}>8:00 AM</option>
						<option value="8:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '8:30 AM' ? 'selected' : '' }}>8:30 AM</option>
						<option value="9:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '9:00 AM' ? 'selected' : '' }}>9:00 AM</option>
						<option value="9:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '9:30 AM' ? 'selected' : '' }}>9:30 AM</option>
						<option value="10:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '10:00 AM' ? 'selected' : '' }}>10:00 AM</option>
						<option value="10:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '10:30 AM' ? 'selected' : '' }}>10:30 AM</option>
						<option value="11:00 AM" {{ old('check_in_time', Request::query('check_in_time')) == '11:00 AM' ? 'selected' : '' }}>11:00 AM</option>
						<option value="11:30 AM" {{ old('check_in_time', Request::query('check_in_time')) == '11:30 AM' ? 'selected' : '' }}>11:30 AM</option>
						<option value="12:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '12:00 PM' ? 'selected' : '' }}>12:00 PM</option>
						<option value="12:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '12:30 PM' ? 'selected' : '' }}>12:30 PM</option>
						<option value="1:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '1:00 PM' ? 'selected' : '' }}>1:00 PM</option>
						<option value="1:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '1:30 PM' ? 'selected' : '' }}>1:30 PM</option>
						<option value="2:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '2:00 PM' ? 'selected' : '' }}>2:00 PM</option>
						<option value="2:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '2:30 PM' ? 'selected' : '' }}>2:30 PM</option>
						<option value="3:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '3:00 PM' ? 'selected' : '' }}>3:00 PM</option>
						<option value="3:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '3:30 PM' ? 'selected' : '' }}>3:30 PM</option>
						<option value="4:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '4:00 PM' ? 'selected' : '' }}>4:00 PM</option>
						<option value="4:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '4:30 PM' ? 'selected' : '' }}>4:30 PM</option>
						<option value="5:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '5:00 PM' ? 'selected' : '' }}>5:00 PM</option>
						<option value="5:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '5:30 PM' ? 'selected' : '' }}>5:30 PM</option>
						<option value="6:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '6:00 PM' ? 'selected' : '' }}>6:00 PM</option>
						<option value="6:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '6:30 PM' ? 'selected' : '' }}>6:30 PM</option>
						<option value="7:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '7:00 PM' ? 'selected' : '' }}>7:00 PM</option>
						<option value="7:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '7:30 PM' ? 'selected' : '' }}>7:30 PM</option>
						<option value="8:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '8:00 PM' ? 'selected' : '' }}>8:00 PM</option>
						<option value="8:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '8:30 PM' ? 'selected' : '' }}>8:30 PM</option>
						<option value="9:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '9:00 PM' ? 'selected' : '' }}>9:00 PM</option>
						<option value="9:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '9:30 PM' ? 'selected' : '' }}>9:30 PM</option>
						<option value="10:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '10:00 PM' ? 'selected' : '' }}>10:00 PM</option>
						<option value="10:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '10:30 PM' ? 'selected' : '' }}>10:30 PM</option>
						<option value="11:00 PM" {{ old('check_in_time', Request::query('check_in_time')) == '11:00 PM' ? 'selected' : '' }}>11:00 PM</option>
						<option value="11:30 PM" {{ old('check_in_time', Request::query('check_in_time')) == '11:30 PM' ? 'selected' : '' }}>11:30 PM</option>
					</select>
					<span class="input-group-addon"><i class="fa fa-clock-o fa-fw"></i></span>
				</div>
			  </div>
			  
			  <div class="col-md-2 col-sm-6 col-xs-6">
				<label>Check Out Date</label>
				<div class="input-group">
				  <input type="text" required="required" name="check_out_date" autocomplete="off" value="{{ Helpers::formatDate(Request::query('check_out_date')) }}" class="form-control" id="parking_check_out_date" placeholder="MM/DD/YYYY">
				  <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
				</div>
			  </div>
			  
			  <div class="col-md-2 col-sm-6 col-xs-6">
				<label>Check Out Time</label>
				{{-- <div class="input-group">
				  <input type="text" required="required" name="check_out_time" autocomplete="off" value="{{ Helpers::formatDate(Request::query('check_out_time')) }}" class="form-control" id="parking_check_out_time" placeholder="hh:mm A">
				  <span class="input-group-addon"><i class="fa fa-clock-o fa-fw"></i></span>
				</div> --}}
				<div class="input-group">
					<select name="check_out_time" required id="parking_check_out_time" class="form-control" placeholder="hh:mm A">
						<option value="default" disabled>hh:mm A</option>
						<option value="12:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '12:00 AM' ? 'selected' : '' }}>12:00 AM</option>
						<option value="12:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '12:30 AM' ? 'selected' : '' }}>12:30 AM</option>
						<option value="1:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '1:00 AM' ? 'selected' : '' }}>1:00 AM</option>
						<option value="1:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '1:30 AM' ? 'selected' : '' }}>1:30 AM</option>
						<option value="2:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '2:00 AM' ? 'selected' : '' }}>2:00 AM</option>
						<option value="2:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '2:30 AM' ? 'selected' : '' }}>2:30 AM</option>
						<option value="3:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '3:00 AM' ? 'selected' : '' }}>3:00 AM</option>
						<option value="3:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '3:30 AM' ? 'selected' : '' }}>3:30 AM</option>
						<option value="4:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '4:00 AM' ? 'selected' : '' }}>4:00 AM</option>
						<option value="4:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '4:30 AM' ? 'selected' : '' }}>4:30 AM</option>
						<option value="5:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '5:00 AM' ? 'selected' : '' }}>5:00 AM</option>
						<option value="5:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '5:30 AM' ? 'selected' : '' }}>5:30 AM</option>
						<option value="6:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '6:00 AM' ? 'selected' : '' }}>6:00 AM</option>
						<option value="6:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '6:30 AM' ? 'selected' : '' }}>6:30 AM</option>
						<option value="7:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '7:00 AM' ? 'selected' : '' }}>7:00 AM</option>
						<option value="7:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '7:30 AM' ? 'selected' : '' }}>7:30 AM</option>
						<option value="8:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '8:00 AM' ? 'selected' : '' }}>8:00 AM</option>
						<option value="8:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '8:30 AM' ? 'selected' : '' }}>8:30 AM</option>
						<option value="9:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '9:00 AM' ? 'selected' : '' }}>9:00 AM</option>
						<option value="9:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '9:30 AM' ? 'selected' : '' }}>9:30 AM</option>
						<option value="10:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '10:00 AM' ? 'selected' : '' }}>10:00 AM</option>
						<option value="10:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '10:30 AM' ? 'selected' : '' }}>10:30 AM</option>
						<option value="11:00 AM" {{ old('check_out_time', Request::query('check_out_time')) == '11:00 AM' ? 'selected' : '' }}>11:00 AM</option>
						<option value="11:30 AM" {{ old('check_out_time', Request::query('check_out_time')) == '11:30 AM' ? 'selected' : '' }}>11:30 AM</option>
						<option value="12:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '12:00 PM' ? 'selected' : '' }}>12:00 PM</option>
						<option value="12:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '12:30 PM' ? 'selected' : '' }}>12:30 PM</option>
						<option value="1:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '1:00 PM' ? 'selected' : '' }}>1:00 PM</option>
						<option value="1:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '1:30 PM' ? 'selected' : '' }}>1:30 PM</option>
						<option value="2:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '2:00 PM' ? 'selected' : '' }}>2:00 PM</option>
						<option value="2:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '2:30 PM' ? 'selected' : '' }}>2:30 PM</option>
						<option value="3:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '3:00 PM' ? 'selected' : '' }}>3:00 PM</option>
						<option value="3:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '3:30 PM' ? 'selected' : '' }}>3:30 PM</option>
						<option value="4:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '4:00 PM' ? 'selected' : '' }}>4:00 PM</option>
						<option value="4:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '4:30 PM' ? 'selected' : '' }}>4:30 PM</option>
						<option value="5:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '5:00 PM' ? 'selected' : '' }}>5:00 PM</option>
						<option value="5:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '5:30 PM' ? 'selected' : '' }}>5:30 PM</option>
						<option value="6:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '6:00 PM' ? 'selected' : '' }}>6:00 PM</option>
						<option value="6:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '6:30 PM' ? 'selected' : '' }}>6:30 PM</option>
						<option value="7:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '7:00 PM' ? 'selected' : '' }}>7:00 PM</option>
						<option value="7:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '7:30 PM' ? 'selected' : '' }}>7:30 PM</option>
						<option value="8:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '8:00 PM' ? 'selected' : '' }}>8:00 PM</option>
						<option value="8:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '8:30 PM' ? 'selected' : '' }}>8:30 PM</option>
						<option value="9:00 PM" {{ old('check_out_time', Request::query('check_out_time')) == '9:00 PM' ? 'selected' : '' }}>9:00 PM</option>
						<option value="9:30 PM" {{ old('check_out_time', Request::query('check_out_time')) == '9:30 PM' ? 'selected' : '' }}>9:30 PM</option>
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
			
			<div class="col-md-1 col-sm-6 col-xs-6">
				<div class="form-gp">
					<button type="submit" id="modifySearch" class="modify-search-button btn transition-effect">SEARCH</button>
				</div>
			</div>
		</form>
	</div>
</div>
<!-- END: MODIFY SEARCH -->