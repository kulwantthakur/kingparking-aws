@extends('layouts.master')

@section('content')

<style>
  /* add media for mobile screen */
  @media only screen and (max-width: 800px) {
    .main-heading{
      font-size: 16px !important;
    }
  }
</style>

<!-- BEGIN: SEARCH SECTION -->
<div style="display: none;"><h1>Affordable, Safe, Secure, & Reliable Airport Parking</h1></div>
<section>
  <div class="row full-width-search">
    <div class="container clear-padding">
      <div class="col-md-12 search-section">
        <h1 style="color: #FFCE45;" class="main-heading"><b>Affordable Airport Parking - Free shuttle</b></h1>
        <p class="hidden visible-lg visible-md" style="color: white; margin-bottom: 40px;">Find the perfect parking spot for your next trip, Whether you are travelling by air or by sea, King Parking is here to help you. Worry less about your parking during your travels. Always An Available Space, with Lowest Price.</p>
        <div role="tabpanel" class="row" style="padding-top: 10px">
          <!-- BEGIN: CATEGORY TAB -->
          <ul class="nav nav-tabs search-top" role="tablist" id="searchTab">
            <li role="presentation" id="tab-flight" class="active text-center text-tab">
              <a href="#flight" aria-controls="flight" role="tab" data-toggle="tab">
                <i class="fa fa-map-marker"></i> 
                <span></span>
                Airport Parking
              </a>
            </li>
            <li role="presentation" id="tab-cruise" class="text-center text-tab">
              <a href="#cruise" aria-controls="cruise" role="tab" data-toggle="tab">
                <i class="fa fa-ship"></i>
                <span></span>
                Cruise Port Parking
              </a>
            </li>
            <li role="presentation" class="text-center text-tab" style="display: none;">
              <a href="#hotel" aria-controls="hotel" role="tab" data-toggle="tab">
                <i class="fa fa-bed"></i> 
                <span></span>
                Hotel Room Only
              </a>
            </li>
            <li role="presentation" class="text-center text-tab" style="display: none;">
              <a href="#bundle" aria-controls="bundle" role="tab" data-toggle="tab">
                <i class="fa fa-suitcase"></i>
                Hotel & Parking
                <span></span>
              </a>
            </li>
            {{-- <li role="presentation" class="text-center text-tab">
              <a href="#taxi" aria-controls="taxi" role="tab" data-toggle="tab">
                <i class="fa fa-plane"></i>
                <span></span>
                Flight Ticket
              </a>
            </li>
            <li role="presentation" class="text-center text-tab">
              <a href="#taxi" aria-controls="taxi" role="tab" data-toggle="tab">
                <i class="fa fa-cab"></i>
                <span></span>
                Car Rental
              </a>
            </li> --}}
          </ul>
          <!-- END: CATEGORY TAB -->

          <!-- BEGIN: TAB PANELS -->
          <div class="tab-content">
            <!-- BEGIN: FLIGHT SEARCH -->
            <div role="tabpanel" class="tab-pane active" id="flight">
              <form action="{{ url('reservation') }}" method="GET" id="searchform1">
                {{-- <div class="col-md-12 product-search-title">Airport Parking</div> --}}
                <div class="clearfix"></div>
                <div class="col-md-2 col-sm-12 search-col-padding">
                  <label>Departing Airport</label>
                  <select name="location" class="selectpicker" id="location" data-live-search="true">
                    @foreach($airport as $ap)
                    <option value="{{ $ap->id }}">{{ $ap->name }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="col-xs-6 col-md-2 col-sm-6 search-col-padding sm-pa-right">
                  <label>Check In Date</label>
                  <div class="input-group">
                    <input type="text" required name="check_in_date" autocomplete="off" class="form-control" id="parking_check_in_date" placeholder="MM/DD/YYYY">
                    <span class="error-message" id="error-parking_check_in_date" style="color: red; display: none;">This field is required.</span>
                  </div>
                </div>
                
                <div class="col-xs-6 col-md-2 col-sm-6 search-col-padding sm-pa-left">
                  <label>Check In Time</label>
                    <div class="input-group">
                        <select name="check_in_time" required id="parking_check_in_time" class="form-control" placeholder="hh:mm A">
                            <option value="">hh:mm A</option>
                            <option value="12:00 AM">12:00 AM</option>
                            <option value="12:30 AM">12:30 AM</option>
                            <option value="01:00 AM">1:00 AM</option>
                            <option value="01:30 AM">1:30 AM</option>
                            <option value="02:00 AM">2:00 AM</option>
                            <option value="02:30 AM">2:30 AM</option>
                            <option value="03:00 AM">3:00 AM</option>
                            <option value="03:30 AM">3:30 AM</option>
                            <option value="04:00 AM">4:00 AM</option>
                            <option value="04:30 AM">4:30 AM</option>
                            <option value="05:00 AM">5:00 AM</option>
                            <option value="05:30 AM">5:30 AM</option>
                            <option value="06:00 AM">6:00 AM</option>
                            <option value="06:30 AM">6:30 AM</option>
                            <option value="07:00 AM">7:00 AM</option>
                            <option value="07:30 AM">7:30 AM</option>
                            <option value="08:00 AM">8:00 AM</option>
                            <option value="08:30 AM">8:30 AM</option>
                            <option value="09:00 AM">9:00 AM</option>
                            <option value="09:30 AM">9:30 AM</option>
                            <option value="10:00 AM">10:00 AM</option>
                            <option value="10:30 AM">10:30 AM</option>
                            <option value="11:00 AM">11:00 AM</option>
                            <option value="11:30 AM">11:30 AM</option>
                            <option value="12:00 PM">12:00 PM</option>
                            <option value="12:30 PM">12:30 PM</option>
                            <option value="01:00 PM">1:00 PM</option>
                            <option value="01:30 PM">1:30 PM</option>
                            <option value="02:00 PM">2:00 PM</option>
                            <option value="02:30 PM">2:30 PM</option>
                            <option value="03:00 PM">3:00 PM</option>
                            <option value="03:30 PM">3:30 PM</option>
                            <option value="04:00 PM">4:00 PM</option>
                            <option value="04:30 PM">4:30 PM</option>
                            <option value="05:00 PM">5:00 PM</option>
                            <option value="05:30 PM">5:30 PM</option>
                            <option value="06:00 PM">6:00 PM</option>
                            <option value="06:30 PM">6:30 PM</option>
                            <option value="07:00 PM">7:00 PM</option>
                            <option value="07:30 PM">7:30 PM</option>
                            <option value="08:00 PM">8:00 PM</option>
                            <option value="08:30 PM">8:30 PM</option>
                            <option value="09:00 PM">9:00 PM</option>
                            <option value="09:30 PM">9:30 PM</option>
                            <option value="10:00 PM">10:00 PM</option>
                            <option value="10:30 PM">10:30 PM</option>
                            <option value="11:00 PM">11:00 PM</option>
                            <option value="11:30 PM">11:30 PM</option>
                        </select>
                    </div>
                </div>
                
                <div class="col-xs-6 col-md-2 col-sm-6 search-col-padding sm-pa-right">
                  <label>Check Out Date</label>
                  <div class="input-group">
                    <input type="text" required name="check_out_date" autocomplete="off" class="form-control" id="parking_check_out_date" placeholder="MM/DD/YYYY">
                    <span class="error-message" id="error-parking_check_out_date" style="color: red; display: none;">This field is required.</span>
                  </div>
                </div>
                
                <div class="col-xs-6 col-md-2 col-sm-6 search-col-padding sm-pa-left">
                  <label>Check Out Time</label>
                    <div class="input-group">
                        <select name="check_out_time" required id="parking_check_out_time" class="form-control" placeholder="hh:mm A">
                            <option value="">hh:mm A</option>
                            <option value="12:00 AM">12:00 AM</option>
                            <option value="12:30 AM">12:30 AM</option>
                            <option value="01:00 AM">1:00 AM</option>
                            <option value="01:30 AM">1:30 AM</option>
                            <option value="02:00 AM">2:00 AM</option>
                            <option value="02:30 AM">2:30 AM</option>
                            <option value="03:00 AM">3:00 AM</option>
                            <option value="03:30 AM">3:30 AM</option>
                            <option value="04:00 AM">4:00 AM</option>
                            <option value="04:30 AM">4:30 AM</option>
                            <option value="05:00 AM">5:00 AM</option>
                            <option value="05:30 AM">5:30 AM</option>
                            <option value="06:00 AM">6:00 AM</option>
                            <option value="06:30 AM">6:30 AM</option>
                            <option value="07:00 AM">7:00 AM</option>
                            <option value="07:30 AM">7:30 AM</option>
                            <option value="08:00 AM">8:00 AM</option>
                            <option value="08:30 AM">8:30 AM</option>
                            <option value="09:00 AM">9:00 AM</option>
                            <option value="09:30 AM">9:30 AM</option>
                            <option value="10:00 AM">10:00 AM</option>
                            <option value="10:30 AM">10:30 AM</option>
                            <option value="11:00 AM">11:00 AM</option>
                            <option value="11:30 AM">11:30 AM</option>
                            <option value="12:00 PM">12:00 PM</option>
                            <option value="12:30 PM">12:30 PM</option>
                            <option value="01:00 PM">1:00 PM</option>
                            <option value="01:30 PM">1:30 PM</option>
                            <option value="02:00 PM">2:00 PM</option>
                            <option value="02:30 PM">2:30 PM</option>
                            <option value="03:00 PM">3:00 PM</option>
                            <option value="03:30 PM">3:30 PM</option>
                            <option value="04:00 PM">4:00 PM</option>
                            <option value="04:30 PM">4:30 PM</option>
                            <option value="05:00 PM">5:00 PM</option>
                            <option value="05:30 PM">5:30 PM</option>
                            <option value="06:00 PM">6:00 PM</option>
                            <option value="06:30 PM">6:30 PM</option>
                            <option value="07:00 PM">7:00 PM</option>
                            <option value="07:30 PM">7:30 PM</option>
                            <option value="08:00 PM">8:00 PM</option>
                            <option value="08:30 PM">8:30 PM</option>
                            <option value="09:00 PM">9:00 PM</option>
                            <option value="09:30 PM">9:30 PM</option>
                            <option value="10:00 PM">10:00 PM</option>
                            <option value="10:30 PM">10:30 PM</option>
                            <option value="11:00 PM">11:00 PM</option>
                            <option value="11:30 PM">11:30 PM</option>
                        </select>
                    </div>
                </div>

                {{-- <div class="col-md-3 col-sm-12 search-col-padding" style="display: none;">
                  <label>Check in</label>
                  <div class="input-group">
                    <input type="text" required="required" name="check_in" autocomplete="off" class="form-control" id="parking_check_in" placeholder="MM/DD/YYYY">
                  </div>
                </div>

                <div class="col-md-3 col-sm-12 search-col-padding" style="display: none;">
                  <label>Check out</label>
                  <div class="input-group">
                    <input type="text" required="required" name="check_out" autocomplete="off" class="form-control" id="parking_check_out" placeholder="MM/DD/YYYY">
                  </div>
                </div> --}}

                {{-- <div class="col-md-2 col-sm-12 search-col-padding">
                  <label>Spots</label><br>
                  <select class="selectpicker" name="spots">
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                  </select>
                </div> --}}

                <input type="hidden" name="cruise" value="0">
                <input type="hidden" name="type" value="parking">
                
                <div class="col-xs-12 col-md-2 col-sm-12">
                    <div class="input-group">
                        <button type="submit" class="search-button btn transition-effect">Find Parking</button>
                    </div>
                </div>
                <div class="clearfix"></div>
              </form>
            </div>
            <!-- END: FLIGHT SEARCH -->

            <!-- START: CRUISE SEARCH -->
            <div role="tabpanel" class="tab-pane" id="cruise">
              <form action="{{ url('reservation') }}" method="GET" id="searchform2">
                {{-- <div class="col-md-12 product-search-title">Cruise Parking</div> --}}
                <div class="clearfix"></div>
                <div class="col-md-2 col-sm-12 search-col-padding">
                  <label>Departing Cruise Port</label>
                  <select name="location" class="selectpicker" id="cruse_location" data-live-search="true">
                    @foreach($cruise_port as $cp)
                    <option value="{{ $cp->id }}">{{ $cp->name }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="col-xs-6 col-md-2 col-sm-6 search-col-padding sm-pa-right">
                  <label>Check In Date</label>
                  <div class="input-group">
                    <input type="text" required name="check_in_date" autocomplete="off" class="form-control" id="cruise_check_in_date" placeholder="MM/DD/YYYY">
                    <span class="error-message" id="error-cruise_check_in_date" style="color: red; display: none;">This field is required.</span>
                  </div>
                </div>
                
                <div class="col-xs-6 col-md-2 col-sm-6 search-col-padding sm-pa-left">
                  <label>Check In Time</label>
                    <div class="input-group">
                        <select name="check_in_time" required id="cruise_check_in_time" class="form-control" placeholder="hh:mm A">
                            <option value="">hh:mm A</option>
                            <option value="12:00 AM">12:00 AM</option>
                            <option value="12:30 AM">12:30 AM</option>
                            <option value="01:00 AM">1:00 AM</option>
                            <option value="01:30 AM">1:30 AM</option>
                            <option value="02:00 AM">2:00 AM</option>
                            <option value="02:30 AM">2:30 AM</option>
                            <option value="03:00 AM">3:00 AM</option>
                            <option value="03:30 AM">3:30 AM</option>
                            <option value="04:00 AM">4:00 AM</option>
                            <option value="04:30 AM">4:30 AM</option>
                            <option value="05:00 AM">5:00 AM</option>
                            <option value="05:30 AM">5:30 AM</option>
                            <option value="06:00 AM">6:00 AM</option>
                            <option value="06:30 AM">6:30 AM</option>
                            <option value="07:00 AM">7:00 AM</option>
                            <option value="07:30 AM">7:30 AM</option>
                            <option value="08:00 AM">8:00 AM</option>
                            <option value="08:30 AM">8:30 AM</option>
                            <option value="09:00 AM">9:00 AM</option>
                            <option value="09:30 AM">9:30 AM</option>
                            <option value="10:00 AM">10:00 AM</option>
                            <option value="10:30 AM">10:30 AM</option>
                            <option value="11:00 AM">11:00 AM</option>
                            <option value="11:30 AM">11:30 AM</option>
                            <option value="12:00 PM">12:00 PM</option>
                            <option value="12:30 PM">12:30 PM</option>
                            <option value="01:00 PM">1:00 PM</option>
                            <option value="01:30 PM">1:30 PM</option>
                            <option value="02:00 PM">2:00 PM</option>
                            <option value="02:30 PM">2:30 PM</option>
                            <option value="03:00 PM">3:00 PM</option>
                            <option value="03:30 PM">3:30 PM</option>
                            <option value="04:00 PM">4:00 PM</option>
                            <option value="04:30 PM">4:30 PM</option>
                            <option value="05:00 PM">5:00 PM</option>
                            <option value="05:30 PM">5:30 PM</option>
                            <option value="06:00 PM">6:00 PM</option>
                            <option value="06:30 PM">6:30 PM</option>
                            <option value="07:00 PM">7:00 PM</option>
                            <option value="07:30 PM">7:30 PM</option>
                            <option value="08:00 PM">8:00 PM</option>
                            <option value="08:30 PM">8:30 PM</option>
                            <option value="09:00 PM">9:00 PM</option>
                            <option value="09:30 PM">9:30 PM</option>
                            <option value="10:00 PM">10:00 PM</option>
                            <option value="10:30 PM">10:30 PM</option>
                            <option value="11:00 PM">11:00 PM</option>
                            <option value="11:30 PM">11:30 PM</option>
                        </select>
                    </div>
                </div>
                
                <div class="col-xs-6 col-md-2 col-sm-6 search-col-padding sm-pa-right">
                  <label>Check Out Date</label>
                  <div class="input-group">
                    <input type="text" required name="check_out_date" autocomplete="off" class="form-control" id="cruise_check_out_date" placeholder="MM/DD/YYYY">
                    <span class="error-message" id="error-cruise_check_out_date" style="color: red; display: none;">This field is required.</span>
                  </div>
                </div>
                
                <div class="col-xs-6 col-md-2 col-sm-6 search-col-padding sm-pa-left">
                  <label>Check Out Time</label>
                  <div class="input-group">
                        <select name="check_out_time" required id="cruise_check_out_time" class="form-control" placeholder="hh:mm A">
                            <option value="">hh:mm A</option>
                            <option value="12:00 AM">12:00 AM</option>
                            <option value="12:30 AM">12:30 AM</option>
                            <option value="01:00 AM">1:00 AM</option>
                            <option value="01:30 AM">1:30 AM</option>
                            <option value="02:00 AM">2:00 AM</option>
                            <option value="02:30 AM">2:30 AM</option>
                            <option value="03:00 AM">3:00 AM</option>
                            <option value="03:30 AM">3:30 AM</option>
                            <option value="04:00 AM">4:00 AM</option>
                            <option value="04:30 AM">4:30 AM</option>
                            <option value="05:00 AM">5:00 AM</option>
                            <option value="05:30 AM">5:30 AM</option>
                            <option value="06:00 AM">6:00 AM</option>
                            <option value="06:30 AM">6:30 AM</option>
                            <option value="07:00 AM">7:00 AM</option>
                            <option value="07:30 AM">7:30 AM</option>
                            <option value="08:00 AM">8:00 AM</option>
                            <option value="08:30 AM">8:30 AM</option>
                            <option value="09:00 AM">9:00 AM</option>
                            <option value="09:30 AM">9:30 AM</option>
                            <option value="10:00 AM">10:00 AM</option>
                            <option value="10:30 AM">10:30 AM</option>
                            <option value="11:00 AM">11:00 AM</option>
                            <option value="11:30 AM">11:30 AM</option>
                            <option value="12:00 PM">12:00 PM</option>
                            <option value="12:30 PM">12:30 PM</option>
                            <option value="01:00 PM">1:00 PM</option>
                            <option value="01:30 PM">1:30 PM</option>
                            <option value="02:00 PM">2:00 PM</option>
                            <option value="02:30 PM">2:30 PM</option>
                            <option value="03:00 PM">3:00 PM</option>
                            <option value="03:30 PM">3:30 PM</option>
                            <option value="04:00 PM">4:00 PM</option>
                            <option value="04:30 PM">4:30 PM</option>
                            <option value="05:00 PM">5:00 PM</option>
                            <option value="05:30 PM">5:30 PM</option>
                            <option value="06:00 PM">6:00 PM</option>
                            <option value="06:30 PM">6:30 PM</option>
                            <option value="07:00 PM">7:00 PM</option>
                            <option value="07:30 PM">7:30 PM</option>
                            <option value="08:00 PM">8:00 PM</option>
                            <option value="08:30 PM">8:30 PM</option>
                            <option value="09:00 PM">9:00 PM</option>
                            <option value="09:30 PM">9:30 PM</option>
                            <option value="10:00 PM">10:00 PM</option>
                            <option value="10:30 PM">10:30 PM</option>
                            <option value="11:00 PM">11:00 PM</option>
                            <option value="11:30 PM">11:30 PM</option>
                        </select>
                    </div>
                </div>

                {{-- <div class="col-md-2 col-sm-3 search-col-padding">
                  <label>Spots</label><br>
                  <select class="selectpicker" name="spots">
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                  </select>
                </div> --}}

                <input type="hidden" name="cruise" value="1">
                <input type="hidden" name="type" value="parking">
                
                <div class="col-xs-12 col-md-2 col-sm-12">
                  <button type="submit" class="search-button btn transition-effect">Find Parking</button>
                </div>
                <div class="clearfix"></div>
              </form>
            </div>
            <!-- END: CRUISE SEARCH -->

            <!-- START: HOTEL SEARCH -->
            <div role="tabpanel" class="tab-pane" id="hotel">
              <form method="GET" action="{{ url('reservation') }}">
                {{-- <div class="col-md-12 product-search-title">Airport Hotel</div> --}}
                <div class="col-md-4 col-sm-12 search-col-padding">
                  <label>Departing Airport</label>
                  <select name="location" class="selectpicker" data-live-search="true">
                    @foreach($airport as $ap)
                    <option value="{{ $ap->id }}">{{ $ap->name }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="col-md-4 col-sm-12 search-col-padding">
                  <label>Check in</label>
                  <div class="input-group">
                    <input type="text" required="required" name="check_in" autocomplete="off" class="form-control check_in" placeholder="MM/DD/YYYY">
                    {{-- <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span> --}}
                  </div>
                </div>

                <div class="col-md-4 col-sm-12 search-col-padding">
                  <label>Check out</label>
                  <div class="input-group">
                    <input type="text" required="required" name="check_out" autocomplete="off" class="form-control check_in" placeholder="MM/DD/YYYY">
                    {{-- <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span> --}}
                  </div>
                </div>

                <div class="col-md-3 col-sm-3 search-col-padding">
                  <label>Rooms</label><br>
                  <select class="selectpicker" name="room" id="room">
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                  </select>
                </div>

                <div class="col-md-3 col-sm-3 search-col-padding">
                  <label>Guests</label><br>
                  <select class="selectpicker" name="guests" id="guests">
                    @for($i=1; $i<6; $i++)
                    <option @if(Request::get('guests')==$i) {{ 'selected' }} @endif value="{{ $i }}">{{ $i }}</option>
                    @endfor
                  </select>
                </div>
                <input type="hidden" name="type" value="room">
                <input type="hidden" name="cruise" value="0">

                <div class="col-md-6 search-col-padding mrg-top-25">
                  <button type="submit" class="search-button btn transition-effect">Search</button>
                </div>
                <div class="clearfix"></div>
              </form>
            </div>
            <!-- END: HOTEL SEARCH -->

            <!-- START: BEGIN Bundle -->
            <div role="tabpanel" class="tab-pane" id="bundle">
              <form method="GET" action="{{ url('bundle') }}">
                <div class="col-md-12 product-search-title">Airport Hotel & Parking</div>
                <div class="col-md-5 col-sm-12 search-col-padding">
                  <label>Locations</label>
                  <select name="location" class="selectpicker" data-live-search="true">
                    @foreach($airport as $ap)
                    <option value="{{ $ap->id }}">{{ $ap->name }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="col-md-3 col-sm-12 search-col-padding">
                  <label>Check in</label>
                  <div class="input-group">
                    <input type="text" required="required" name="check_in" autocomplete="off" class="form-control check_in" placeholder="MM/DD/YYYY">
                    {{-- <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span> --}}
                  </div>
                </div>

                <div class="col-md-3 col-sm-12 search-col-padding">
                  <label>Check out</label>
                  <div class="input-group">
                    <input type="text" required="required" name="check_out" autocomplete="off" class="form-control check_out" placeholder="MM/DD/YYYY">
                    {{-- <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span> --}}
                  </div>
                </div>

                <div class="col-md-5 col-sm-3 search-col-padding">
                  <label>Spots</label><br>
                  <select class="selectpicker" name="spots">
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                  </select>
                </div>

                <div class="col-md-3 col-sm-3 search-col-padding">
                  <label>Rooms</label><br>
                  <select class="selectpicker" name="room" id="room">
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                  </select>
                </div>

                <div class="col-md-3 col-sm-3 search-col-padding">
                  <label>Guests</label><br>
                  <select class="selectpicker" name="guests" id="guests">
                    @for($i=1; $i<6; $i++)
                    <option @if(Request::get('guests')==$i) {{ 'selected' }} @endif value="{{ $i }}">{{ $i }}</option>
                    @endfor
                  </select>
                </div>
                <input type="hidden" name="type" value="both">
                <input type="hidden" name="cruise" value="0">
                <div class="clearfix"></div>
                <div class="col-md-12 search-col-padding">
                  <button type="submit" class="search-button btn transition-effect">Search</button>
                </div>
                <div class="clearfix"></div>
              </form>
            </div>
            <!-- END: Bundle -->

            <!-- START: CAR SEARCH -->
            <div role="tabpanel" class="tab-pane" id="taxi">
              <div class="col-md-12 product-search-title">Coming soon...</div>
               {{--  <form >
                  <div class="col-md-12 product-search-title">Search Perfect Car</div>
                  <div class="col-md-6 col-sm-6 search-col-padding">
                    <label>Pick Up Location</label>
                    <div class="input-group">
                      <input type="text" name="departure-city" class="form-control" required placeholder="E.g. New York">
                      <span class="input-group-addon"><i class="fa fa-map-marker fa-fw"></i></span>
                    </div>
                  </div>
                  <div class="col-md-6 col-sm-6 search-col-padding">
                    <label>Drop Off Location</label>
                    <div class="input-group">
                      <input type="text" name="destination-city" class="form-control" required placeholder="E.g. New York">
                      <span class="input-group-addon"><i class="fa fa-map-marker fa-fw"></i></span>
                    </div>
                  </div>
                  <div class="clearfix"></div>
                  <div class="col-md-6 col-sm-6 search-col-padding">
                    <label>Pick Up Date</label>
                    <div class="input-group">
                      <input type="text" id="car_start" class="form-control" placeholder="MM/DD/YYYY">
                      <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
                    </div>
                  </div>
                  <div class="col-md-6 col-sm-6 search-col-padding">
                    <label>Pick Off Date</label>
                    <div class="input-group">
                      <input type="text" id="car_end" class="form-control" placeholder="MM/DD/YYYY">
                      <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
                    </div>
                  </div>
                  <div class="clearfix"></div>
                  <div class="col-md-6 col-sm-6 search-col-padding">
                    <label>Car Brnad(Optional)</label><br>
                    <select class="selectpicker" name="brand">
                      <option>BMW</option>
                      <option>Audi</option>
                      <option>Mercedes</option>
                      <option>Suzuki</option>
                      <option>Honda</option>
                      <option>Hyundai</option>
                      <option>Toyota</option>
                    </select>
                  </div>
                  <div class="col-md-6 col-sm-6 search-col-padding">
                    <label>Car Type(Optional)</label><br>
                    <select class="selectpicker" name="car_type">
                      <option>Limo</option>
                      <option>Sedan</option>
                    </select>
                  </div>
                  <div class="clearfix"></div>
                  <div class="col-md-12 search-col-padding">
                    <button type="submit" class="search-button btn transition-effect">Search Cars</button>
                  </div>
                  <div class="clearfix"></div>
                </form> --}}
              </div>
              <!-- END: CAR SEARCH -->
            </div>
            <!-- END: TAB PANE -->
          </div>
        </div>
      {{-- <div class="offer-slider">
        <div class="owl-carousel col-md-4 text-right" id="offer1">
          <div class="item">
            <h3>Hong Kong Fun</h3>
            <h4>Starting From $599/Person</h4>
            <a href="#">KNOW MORE</a>
          </div>
          <div class="item">
            <h3>Romantic Paris</h3>
            <h4>Starting From $999/Person</h4>
            <a href="#">KNOW MORE</a>
          </div>
          <div class="item">
            <h3>Sky High Dubai</h3>
            <h4>Starting From $399/Person</h4>
            <a href="#">KNOW MORE</a>
          </div>
        </div>
      </div> --}}
    </div>
  </div>
</section>  
<!-- END: SEARCH SECTION -->

<!-- BEGIN: Top Airports -->
<section id="recent-blog">
  <div class="row top-offer">
    <div class="container">
      <div class="section-title text-center">
        <h2>Popular Airports</h2>
      </div>
      
    <div class="row mrg-top-5">
      <div class="col-lg-3 col-md-6 col-12 mb-3 position-unset">
          <div class="card room-grid-view mrg-bot-15">
            <a href="{{ url('new-york-kennedy-airport-parking') }}">
             <img src="{{ url('assets/images/jfk_airport.webp') }}" class="card-img-top" alt="New York, Kennedy (JFK) Airport" width="100%" height="200">
             <div class="card-body text-center">
              <h5 class="card-title mb-0 btn-airport">Kennedy (JFK) Airport Parking</h5>
            </div>
          </a>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 col-12 mb-3 position-unset">
        <div class="card room-grid-view mrg-bot-15">
          <a href="{{ url('fll-airport-parking-ft-lauderdale') }}">
           <img src="{{ url('assets/images/fort_lauderdale.webp') }}" class="card-img-top" alt="Fort Lauderdale Airport" width="100%" height="200">
           <div class="card-body text-center">
             <h5 class="card-title mb-0 btn-airport">Fort Lauderdale (FLL) Airport Parking</h5>
           </div>
         </a>
       </div>
     </div>
     <div class="col-lg-3 col-md-6 col-12 mb-3 position-unset">
      <div class="card room-grid-view mrg-bot-15">
        <a href="{{ url('sea-airport-parking-seattle') }}">
         <img src="{{ url('assets/images/seattle_tacoma.webp') }}" class="card-img-top" alt="Seattle Tacoma (SEA) Airport" width="100%" height="200">
         <div class="card-body text-center">
           <h5 class="card-title mb-0 btn-airport">Seattle Tacoma (SEA) Airport Parking</h5>
         </div>
       </a>
     </div>
   </div>
   <div class="col-lg-3 col-md-6 col-12 mb-3 position-unset">
    <div class="card room-grid-view mrg-bot-15">
      <a href="{{ url('atl-airport-parking-atlanta') }}">
       <img src="{{ url('assets/images/atlanta_airport.webp') }}" class="card-img-top" alt="Atlanta (ATL) Airport" width="100%" height="200">
       <div class="card-body text-center">
         <h5 class="card-title mb-0 btn-airport">Atlanta (ATL) Airport Parking</h5>
       </div>
     </a>
   </div>
  </div>
</div>

</div>
</div>
</section>
<!-- END: Top Airports -->

<!-- <div class="text-center embed-youtube" style="background-color: white;">
  <video width="100%" height="auto" poster="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"
  controls="controls" preload="metadata" style="max-height: 500px; max-width: 800px;">
  <source src="https://youtu.be/0nSKd5srELM" type="video/mp4">
    Your browser does not support the video tag.
  </video>
  
<iframe style="max-height: 500px; max-width: 800px;" width="853" height="480" src="https://www.youtube.com/embed/0nSKd5srELM" title="Airport Parking" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
</div> -->

<!-- BEGIN: HOW IT WORK -->
<section id="how-it-work">
  <div class="row work-row">
    <div class="container">
      <div class="section-title text-center">
        <h2>HOW IT WORKS?</h2>
        <h4>SEARCH - SELECT - BOOK</h4>
        <div class="space"></div>
        <p>
          Enter your airport or sea port of departure and trip dates to choose from the most affordable, safe and convenient parking locations on the market,<br> Best Price Guaranteed! You may also email us on <a href="mailto:Park@kingparking.us">Park@kingparking.us</a>
        </p>
      </div>
      <div class="work-step">
        <div class="col-md-4 col-sm-4 first-step text-center">
          <i class="fa fa-search"></i>
          <h5>SEARCH</h5>
          <p>Firstly, start by researching the airport you will be flying from. Different parking facilities options come with varying price and proximity to the terminal more important to you. King Parking have dedicated pages providing information about parking options, rates, and locations.</p>
        </div>
        <div class="col-md-4 col-sm-4 second-step text-center">
          <i class="fa fa-heart-o"></i>
          <h5>SELECT</h5>
          <p>From KingParking.us home page, select your airport or sea port of departure, enter your parking dates, and click SEARCH. You will get the best prices on the market so you can choose best one.</p>
        </div>
        <div class="col-md-4 col-sm-4 third-step text-center">
          <i class="fa fa-shopping-cart"></i>
          <h5>BOOK</h5>
          <p>Choose your most convenient reservation and pre-pay it online, securely and with no hidden costs. Remember, cancellation is free for all reservations. With KingParking.us No room reservation or shuttle booking is required.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<!--END: HOW IT WORK -->

<!-- START: Packages Section -->

@include('partials.packages')

<!-- END: Packages Section -->

<!-- START: WHY CHOOSE US SECTION -->
<section id="why-choose-us">
  <div class="row choose-us-row">
    <div class="container clear-padding">
      <div class="light-section-title text-center">
        <h2>WHY CHOOSE US?</h2>
        <h4>REASONS TO TRUST US</h4>
        <div class="space"></div>
        <p>
          Active SSL(Security Certificate) keeps your credit card payment and private information safe, <br> and is never shared with any other parties or third-party advertising campaigns.
        </p>
      </div>
      <div class="col-md-4 col-sm-4 wow slideInLeft">
        <div class="choose-us-item text-center">
          <div class="choose-icon"><i class="fa fa-suitcase"></i></div>
          <h4>Lowest Price</h4>
          <p>Pricing as low as $2.95, depending on length and time of stay, space availability, and seasonal cost variances. We provide lowest fees with the highest quality of security, safety & convenience to you and your vehicle.</p>
          <a href="{{ url('low-price') }}">KNOW MORE</a>
        </div>
      </div>
      <div class="col-md-4 col-sm-4 wow slideInUp">
        <div class="choose-us-item text-center">
          <div class="choose-icon"><i class="fa fa-phone"></i></div>
          <h4>Dedicated Support</h4>
          <p>KingParking.us customer service team is available through email, chat, or phone to assist you anytime. Friendly Web Access Best Customer Support Less Wait Time at Facility Vehicle Security.</p>
          <a href="{{ url('dedicated-support') }}">KNOW MORE</a>
        </div>
      </div>
      <div class="col-md-4 col-sm-4 wow slideInRight">
        <div class="choose-us-item text-center">
          <div class="choose-icon"><i class="fa fa-smile-o"></i></div>
          <h4>Reservations Policy</h4>
          <p>Free cancelation, Our goal at KingParking.us is to make your purchasing experience easy, efficient and affordable, so we can get you on your way to your travel destination. Any Question? contact us at: Park@kingparking.us</p>
          <a href="{{ url('reservation-policy') }}">KNOW MORE</a>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- END: WHY CHOOSE US SECTION -->

@php
  $airports->whereNotNull('slug')->sortBy('slug');
  $usa_airports=$airports->where('country', 'USA')->where('cruise', 0);
  $usa_cruise=$airports->where('country', 'USA')->where('cruise', 1);
  $can_airports=$airports->where('country', 'CAN')->where('cruise', 0);
  
  $first_column=$usa_airports->take(18);
  $second_column=$usa_airports->skip(18)->take(18);
  $third_column=$usa_airports->skip(36)->take(18);
  $fourth_column=$usa_airports->skip(54)->take(18);
@endphp
<!-- BEGIN: HOW IT WORK -->
<section id="how-it-work">
  <div class="row work-row">
    <div class="container">
      
      <div class="section-title text-center">
        <h2><i class="fa fa-plane"></i>American Airports</h2><br>
        <div class="row">
          <div class="col-xs-12 col-md-3 col-sm-6">
            @foreach($first_column as $d)
            <div class="best-airport text-left">
              <a href="{{ asset($d->slug) }}" class="">{{ $d->name }}</a>
            </div>
            @endforeach
          </div>

          <div class="col-xs-12 col-md-3 col-sm-6">
            @foreach($second_column as $d)
            <div class="best-airport text-left">
              <a href="{{ asset($d->slug) }}" class="">{{ $d->name }}</a>
            </div>
            @endforeach
          </div>

          <div class="col-xs-12 col-md-3 col-sm-6">
            @foreach($third_column as $d)
            <div class="best-airport text-left">
              <a href="{{ asset($d->slug) }}" class="">{{ $d->name }}</a>
            </div>
            @endforeach
          </div>

          <div class="col-xs-12 col-md-3 col-sm-6">
            @foreach($fourth_column as $d)
            <div class="best-airport text-left">
              <a href="{{ asset($d->slug) }}" class="">{{ $d->name }}</a>
            </div>
            @endforeach
          </div>
        </div>
      </div>

      {{-- canada --}}
      <div class="section-title text-center">
        <h2><i class="fa fa-plane"></i>Canada Airports</h2><br>
        <div class="row">
          <div class="col-xs-12 col-md-3 col-sm-6">
            @foreach($can_airports->take(2) as $d)
            <div class="best-airport text-left">
              <a href="{{ asset($d->slug) }}" class="">{{ $d->name }}</a>
            </div>
            @endforeach
          </div>

          <div class="col-xs-12 col-md-3 col-sm-6">
            @foreach($can_airports->skip(2)->take(1) as $d)
            <div class="best-airport text-left">
              <a href="{{ asset($d->slug) }}" class="">{{ $d->name }}</a>
            </div>
            @endforeach
          </div>

          <div class="col-xs-12 col-md-3 col-sm-6">
            @foreach($can_airports->skip(3)->take(1) as $d)
            <div class="best-airport text-left">
              <a href="{{ asset($d->slug) }}" class="">{{ $d->name }}</a>
            </div>
            @endforeach
          </div>

          <div class="col-xs-12 col-md-3 col-sm-6">
            @foreach($can_airports->skip(4)->take(1) as $d)
            <div class="best-airport text-left">
              <a href="{{ asset($d->slug) }}" class="">{{ $d->name }}</a>
            </div>
            @endforeach
          </div>
        </div>
      </div>

      {{-- cruise ports --}}
      <div class="section-title text-center">
        <h2><i class="fa fa-ship"></i>American Seaports</h2><br>
        <div class="row">
          <div class="col-xs-12 col-md-3 col-sm-6">
            @foreach($usa_cruise->take(2) as $d)
            <div class="best-airport text-left">
              <a href="{{ asset($d->slug) }}" class="">{{ $d->name }}</a>
            </div>
            @endforeach
          </div>

          <div class="col-xs-12 col-md-3 col-sm-6">
            @foreach($usa_cruise->skip(2)->take(1) as $d)
            <div class="best-airport text-left">
              <a href="{{ asset($d->slug) }}" class="">{{ $d->name }}</a>
            </div>
            @endforeach
          </div>

          <div class="col-xs-12 col-md-3 col-sm-6">
            @foreach($usa_cruise->skip(3)->take(1) as $d)
            <div class="best-airport text-left">
              <a href="{{ asset($d->slug) }}" class="">{{ $d->name }}</a>
            </div>
            @endforeach
          </div>

          <div class="col-xs-12 col-md-3 col-sm-6">
            @foreach($usa_cruise->skip(4)->take(1) as $d)
            <div class="best-airport text-left">
              <a href="{{ asset($d->slug) }}" class="">{{ $d->name }}</a>
            </div>
            @endforeach
          </div>
        </div>
      </div>


    </div>
  </div>
</section>

@endsection
@push('script')
{{-- <script  type="text/javascript">
  document.querySelector('input[name="check_in_time"]').addEventListener('contextmenu', function(e) {
    e.preventDefault();
});
</script> --}}
<script type="text/javascript">  
  /* SLIDER SETTINGS */
  jQuery(function($){
    "use strict";
    $.supersized({

          //Functionality
          slideshow               :   1,    //Slideshow on/off
          autoplay        : 1,    //Slideshow starts playing automatically
          start_slide             :   1,    //Start slide (0 is random)
          random          :   0,    //Randomize slide order (Ignores start slide)
          slide_interval          :   10000,  //Length between transitions
          transition              :   1,    //0-None, 1-Fade, 2-Slide Top, 3-Slide Right, 4-Slide Bottom, 5-Slide Left, 6-Carousel Right, 7-Carousel Left
          transition_speed    : 500,  //Speed of transition
          new_window        : 1,    //Image links open in new window/tab
          pause_hover             :   0,    //Pause slideshow on hover
          keyboard_nav            :   0,    //Keyboard navigation on/off
          performance       : 1,    //0-Normal, 1-Hybrid speed/quality, 2-Optimizes image quality, 3-Optimizes transition speed // (Only works for Firefox/IE, not Webkit)
          image_protect     : 1,    //Disables image dragging and right click with Javascript

          //Size & Position
          min_width           :   0,    //Min width allowed (in pixels)
          min_height            :   0,    //Min height allowed (in pixels)
          vertical_center         :   1,    //Vertically center background
          horizontal_center       :   1,    //Horizontally center background
          fit_portrait          :   1,    //Portrait images will not exceed browser height
          fit_landscape     :   0,    //Landscape images will not exceed browser width
          
          //Components
          navigation              :   1,    //Slideshow controls on/off
          thumbnail_navigation    :   1,    //Thumbnail navigation
          slide_counter           :   1,    //Display slide numbers
          slide_captions          :   1,    //Slide caption (Pull from "title" in slides array)
          slides          :   [   //Slideshow Images
          {image : 'assets/images/aeroplane.webp', title : 'Slide 1'},
          // {image : 'assets/images/airport-parking.jpg', title : 'Slide 2'},
          // {image : 'assets/images/car-parking.jpeg', title : 'Slide 3'},
          ]
        });
      $('.search-button').click(function(){
        $(".search-button").css("opacity", "0.7");
        $('.search-button').text('Finding...');
      });
  });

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

  document.getElementById('searchform1').addEventListener('submit', function (event) {
      const datePickerIds = ['parking_check_in_date', 'parking_check_out_date',];
      if (!validateDatePickers('searchform1', datePickerIds)) {
          event.preventDefault(); // Prevent form submission if validation fails
      }
  });

  document.getElementById('searchform2').addEventListener('submit', function (event) {
      const datePickerIds = [ 'cruise_check_in_date', 'cruise_check_out_date'];
      if (!validateDatePickers('searchform2', datePickerIds)) {
          event.preventDefault(); // Prevent form submission if validation fails
      }
  });
</script>
@endpush