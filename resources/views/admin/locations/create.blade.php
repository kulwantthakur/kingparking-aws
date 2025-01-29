@extends('admin.layouts.master')

@section("style")
<style>
    .card-header{
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
</style>
@endsection
@section('content')

<div class="container-fluid">
	<div class="row bg-title">
		<div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
			<h4 class="page-title">Create Location</h4> </div>
           
			<div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
				<a href="{{ url('admin/getlocations') }}" class="btn btn-danger pull-right m-l-20 hidden-xs hidden-sm waves-effect waves-light"><i class="fa fa-refresh"></i> Sync
				</a>
				<ol class="breadcrumb">
					<li><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
					<li class="active">Create Location</li>
				</ol>
			</div>
			<!-- /.col-lg-12 -->
		</div>

		@if(Session::has('msg'))
		<div class="col-md-12">
			<p class="alert alert-success">
				 {{ Session::get('msg') }}
				<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
			</p>
		</div>
		@endif

		<div class="row">
			<div class="col-sm-12">
				<div class="white-box">
                    <h3 class="box-title text-center">Create Location</h3><hr>
    
                    <form class="form-horizontal form-material" method="POST" action="{{route("admin.locations.store")}}">
                        @csrf
                        <div class="row"> 
                            <div class="col-md-6"> 
                                <input type="hidden" name="api_location" value="0"/>
                                <div class="form-group">
                                    <label class="col-md-12">Location Name
                                        <input type="text" required="" name="name" value="" placeholder="" autofocus=""  class="form-control form-control-line"/>
                                    </label>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-12">Email Address
                                        <input type="email" required="" name="email" value="" placeholder="" autofocus="" class="form-control form-control-line"/>
                                        @error('email')<span class="text-danger">{{ $message }}</span>@enderror
                                    </label>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-12">Phone number
                                        <input type="text" required="" name="phone_number" value="" placeholder="" autofocus=""  class="form-control form-control-line"/>
                                    </label>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-12">Fax number
                                        <input type="text" name="fax_number" value="" placeholder="" autofocus=""  class="form-control form-control-line"/>
                                    </label>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-12">Country
                                        <input type="text" required="" name="country" value="" placeholder="" autofocus=""  class="form-control form-control-line"/>
                                    </label>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-12">State
                                        <input type="text" required="" name="state" value="" placeholder="" autofocus=""  class="form-control form-control-line"/>
                                    </label>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-12">City
                                        <input type="text" required="" name="city" value="" placeholder="" autofocus=""  class="form-control form-control-line"/>
                                    </label>
                                </div>
                                {{-- <div class="form-group">
                                    <label class="col-md-12">Timezone
                                        <input type="text" name="timezone" value="" placeholder="" autofocus=""  class="form-control form-control-line"/>
                                    </label>
                                </div>   --}}
                                <div class="form-group">
                                    <label class="col-md-12">Address
                                        <input type="text" required="" name="address" value="" placeholder="" autofocus=""  class="form-control form-control-line"/>
                                    </label>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-12">Zip/Postal Code
                                        <input type="text" required="" name="postal_code" value="" placeholder="" autofocus=""  class="form-control form-control-line"/>
                                    </label>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-12">Specific Direction
                                        <input type="text" name="specific_direction" value="" placeholder="" autofocus=""  class="form-control form-control-line"/>
                                    </label>
                                </div>
                                {{-- <div class="form-group">
                                    <label class="col-md-12">Checkin Time
                                        <input type="time" required="" name="checkin_time" value="" placeholder="" autofocus=""  class="form-control form-control-line"/>
                                    </label>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-12">Trip Advisor ID
                                        <input type="text" required="" name="trip_advisor_id" value="" placeholder="" autofocus=""  class="form-control form-control-line"/>
                                    </label>
                                </div> --}}
                            </div>
                            <div class="col-md-6"> 
                                <div class="form-group">
                                    <label class="col-md-12">Front Desk Officer
                                        <input type="text" name="front_desk_officer" value="" placeholder="" autofocus=""  class="form-control form-control-line"/>
                                    </label>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-12">Description
                                        <textarea class="form-control form-control-line" name="description"> </textarea>
                                    </label>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-12">Special Conditions
                                        <textarea class="form-control form-control-line" name="special_condition"> </textarea>
                                    </label>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-12">Shuttle info summary
                                        <textarea class="form-control form-control-line" name="shuttle_info_summary"> </textarea>
                                    </label>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-12">Shuttle info Details
                                        <input type="text" required="" name="shuttle_info_details" value="" placeholder="" autofocus=""  class="form-control form-control-line"/>
                                    </label>
                                </div>
                                <div class="form-group"> 
                                    <label style="margin-left:13px">Shuttle Available</label>
                                    <label class="switch">
                                        <input name="shuttle_available" value="1" type="checkbox">
                                        <span class="slider round"></span>
                                    </label>
                                </div>

                                {{-- <div class="row">
                                    <div class="col-md-12"> 
                                        <h4>Shuttle Schedule </h4>
                                    </div>
                                    <div class="col-md-12" style="display:flex">                                        
                                        <div class="form-group" style="margin-right:10px">
                                            <label class="col-md-12">From Time
                                                <input type="time" required="" name="from_time_1" value="" placeholder="" autofocus=""  class="form-control form-control-line"/>
                                            </label>
                                        </div>
                                        <div class="form-group" style="margin-right:10px">
                                            <label class="col-md-12">To Time
                                                <input type="time" required="" name="to_time_1" value="" placeholder="" autofocus=""  class="form-control form-control-line"/>
                                            </label>
                                        </div>
                                        <div class="form-group" style="margin-right:10px">
                                            <label class="col-md-12">Frequency
                                                <select class="form-control" name="frequency_1">
                                                    <option>On Demand</option>
                                                    <option>No Shuttle</option>
                                                </select>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="col-md-12">Comment
                                                <input type="text" required="" name="comment_1" value="" placeholder="" autofocus=""  class="form-control form-control-line"/>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-12" style="display:flex">
                                        <div class="form-group" style="margin-right:10px">
                                            <label class="col-md-12">From Time
                                                <input type="time" required="" name="from_time_2" value="" placeholder="" autofocus=""  class="form-control form-control-line"/>
                                            </label>
                                        </div>
                                        <div class="form-group" style="margin-right:10px">
                                            <label class="col-md-12">To Time
                                                <input type="time" required="" name="to_time_2" value="" placeholder="" autofocus=""  class="form-control form-control-line"/>
                                            </label>
                                        </div>
                                        <div class="form-group" style="margin-right:10px">
                                            <label class="col-md-12">Frequency
                                                <select class="form-control" name="frequency_2">
                                                    <option>On Demand</option>
                                                    <option>No Shuttle</option>
                                                </select>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="col-md-12">Comment
                                                <input type="text" required="" name="comment_2" value="" placeholder="" autofocus=""  class="form-control form-control-line"/>
                                            </label>
                                        </div>
                                    </div>
                                </div> --}}
                                
                                <div class="form-group">
                                    <div class="col-sm-12">
                                        <button class="btn btn-success">Update</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
    
                </div>
			</div>
		</div>
		<!-- /.row -->
	</div>

	@endsection