@extends('layouts.master')

@push('style')
    <style>
        .price-box {
            padding: 10px !important;
        }
    </style>
@endpush


@section('content')
    <!-- START: PAGE TITLE -->
    {{-- <div class="row page-title">
        <div class="container clear-padding text-center">
            <h3>YOUR SELECTION</h3>
            <h4>{{ $location->name }}</h4>
            <span><i class="fa fa-calendar"></i> Check In: {{ Helpers::getStringDate(Session::get('from')) }} <i class="fa fa-calendar"></i> Check Out: {{ Helpers::getStringDate(Session::get('to')) }} <i class="fa fa-map-marker"></i>{{ Session::get('spots') }}</span>
        </div>
    </div> --}}
    <!-- END: PAGE TITLE -->
    @php
        $res=Session::get('reservation');
        $sold_out=0;
        if(isset($types->cost->reservation->parking_sold_out) && $types->cost->reservation->parking_sold_out){
            $sold_out=1;
        }

        $currency=Helpers::getCurrency($location->currency->code);
    @endphp
    <!-- START: BOOKING TAB -->
    <div class="row booking-tab hidden-xs">
        <div class="container clear-padding">
            <ul class="nav nav-tabs">
                {{-- data-toggle="tab" href="#review-booking" --}}
                <li class="col-md-12 col-sm-12 col-xs-12"><a class="text-center"><i class="fa fa-calendar"></i> <span
                                style="text-transform: capitalize;">{{  $res['type'] }} Price Summary</span></a></li>
                {{-- <li class="col-md-4 col-sm-4 col-xs-4"><a data-toggle="tab" href="#passenger-info" class="text-center"><i class="fa fa-male"></i> <span>Passenger Info</span></a></li>	 --}}
                {{-- <li class="col-md-6 col-sm-6 col-xs-6"><a data-toggle="tab" href="#billing-info" class="text-center"><i class="fa fa-check-square"></i> <span>Billing Info</span></a></li> --}}
            </ul>
        </div>
    </div>

    <div class="row booking-detail padd-top-10">
        <div class="container clear-padding">
            <div class="tab-content">
                <div id="review-booking" class="tab-pane fade in active">
                    <div class="col-md-8 col-sm-8">
                        <div class="location-box">
                            <h4 class="header-box">Your Selected
                                location <?= $sold_out == 1 ? 'is <b class="text-danger">Sold Out</b>' : "" ?></h4>
                            <div class="booking-summary-v2">
                                <div class="col-md-3 col-sm-6 clear-padding hidden-xs">
                                    @if($location->photos)
                                        <img style="max-height: 100px" src="{{ $location->photos[0]->filename }}" alt="cruise">
                                    @endif
                                </div>
                                <div class="col-md-7 col-sm-6">
                                    <h4 class="text-blue">{{ $location->name }}</h4>
                                    <p>
                                        <b><i class="fa fa-map-marker"></i> {{ $location->address.', '.$location->city.', '.$location->state->code.', '.$location->country->code }}
                                        </b></p>
                                    {{-- <div class="col-md-12 col-sm-6 col-xs-6 clear-padding">
                                        <p>Check In</p>
                                        <p><i class="fa fa-calendar"></i> {{ Helpers::getStringDate(Session::get('from')) }}</p>
                                    </div>
                                    <div class="col-md-12 col-sm-6 col-xs-6 clear-padding">
                                        <p>Check Out</p>
                                        <p><i class="fa fa-calendar"></i> {{ Helpers::getStringDate(Session::get('to')) }}</p>
                                    </div> --}}
                                    <div class="padd-bot-10">
                                        @if(Session::get('reservation')['type']=="parking")
                                            <i class="fa fa-map-marker"></i>
                                            Parking Type: <b>{{ $types->type_name }}</b>
                                        @else
                                            <i class="fa fa-bed"></i>
                                            Room Type: <b>{{ $types->type_name }}</b>
                                        @endif
                                    </div>
                                    {{-- <div class="padd-bot-10">
                                        <i class="fa fa-clock-o"></i>
                                        Minimum booking days: <b>{{ $location->minimum_booking_days }} days</b>
                                    </div> --}}

                                    @if($location->directions)
                                        <div class="padd-bot-10">
                                            <i class="fa fa-hand-o-right"></i>
                                            Directions: <b>{{ $location->directions }}</b>
                                        </div>
                                    @endif
                                </div>
                                <div class="clearfix visible-sm-block"></div>
                                {{-- <div class="col-md-1 text-center">
                                    <a href="{{ url()->previous() }}">BACK</a>
                                </div> --}}
                            </div>
                        </div>


                        <div class="location-box mrg-top-15">
                            <h4 class="header-box">Parking Type</h4>
                            <div class="row">
                                @foreach($allTypes as $t)
                                    <div class="col-md-6">
                                        <a href="{{ url('reservation/summary').'?type_id='.$t->type_id }}">
                                            <div class="select_type_button">
                                                <div class="price-box price pull-left"
                                                     @if($t->type_id==Request::query('type_id')) style="background: black;" @endif>
                                                    {{ Helpers::getCurrency($location->currency->code)."".$t->price }}
                                                    <br>
                                                    PER DAY
                                                </div>
                                                <div class="pull-right">
                                                    <div class="font-15 mrg-top-10">
                                                        @if($t->type_id==Request::query('type_id'))
                                                            <i class="fa fa-check-circle"></i>
                                                            Selected >
                                                        @else
                                                            Select >
                                                        @endif
                                                        <small>{{ $t->type_name }}</small></div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Price summary to only show on mobile devices--}}
                        <div class="mrg-top-15 booking-sidebar hidden-lg hidden-md hidden-sm">
                            <div class="sidebar-item" style="margin-bottom: 15px;">
                                <h4>
                                    <i class="fa fa-bookmark"></i>Price Summary
                                    <a class="pull-right btn btn-sm btn-success" onclick="showModal();">Edit</a>
                                </h4>
                                <div class="sidebar-body">
                                    @if($sold_out==1)
                                        <div class="text-center text-red">
                                            <p><b style="font-size: 18px;">Sold Out in selected dates</b></p>
                                        </div>
                                    @endif
                                    <div class="padd-bot-10">Check In
                                        <span class="pull-right">
                                            {{ Helpers::getStringDate($res['from'], 'Y-m-d H:i:s', 'd M Y h:i a') }}
                                        </span>
                                    </div>
                                    <div class="padd-bot-10">Check Out
                                        <span class="pull-right">
                                            {{ Helpers::getStringDate($res['to'], 'Y-m-d H:i:s', 'd M Y h:i a') }}
                                        </span>
                                    </div>
                                    <div class="padd-bot-10">Days of parking
                                        <span class="pull-right">
                                            {{ $res['number_of_days'] }}
                                        </span>
                                    </div>
                                    @if(isset($types->cost->warning))
                                        <div class="text text-red">
                                            <b>Note: {{ $types->cost->warning }}</b>
                                        </div>
                                    @endif

                                    <hr>
                                    <div class="padd-bot-10">
                                        {{-- {{ $currency."".$types->price }} <span class="text-blue">x</span> {{ $types->number_of_days }} days --}}
                                        Subtotal
                                        <span class="pull-right">
                                            {{ $currency . number_format($types->cost->reservation->sub_total, 2) }}
                                        </span>
                                    </div>
                                    @foreach($types->cost->reservation->fees as $fee)
                                        @if($fee->id!=25)
                                            <div class="padd-bot-10">{{ $fee->name }}
                                                <span class="pull-right">
                                            {{ $currency."".$fee->total }}
                                        </span>
                                            </div>
                                        @endif
                                    @endforeach

                                    <div class="padd-bot-10">Service Fee
                                        <span class="pull-right">
                                            {{ $currency . number_format($res['service_fee'] ?? 0, 2) }}
                                        </span>
                                    </div>
                                    @if($types->cost->reservation->tax_total!=0)
                                        <div class="padd-bot-10">Taxes
                                            <span class="pull-right">
                                            {{ $currency."".$types->cost->reservation->tax_total }}
                                        </span>
                                        </div>
                                    @endif

                                    <div class="padd-bot-10">Due at Location
                                        <span class="pull-right">
                                        {{ $currency."".$types->cost->reservation->due_at_location }}
                                        </span>
                                    </div>
                                    <div class="font-20 text-blue">Due Now
                                        <span class="pull-right">
                                            {{ $currency . number_format($res['pay_now'], 2) }}
                                        </span>
                                    </div>
                                    <hr>

                                    <div class="total text-blue">Grand Total
                                        <span class="pull-right">
                                            {{ $currency . number_format($res['grand_total'], 2) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="login-box">
                            <h3>
                                Guest Information
                            </h3>
                            <div class="booking-form row">
                                <form method="POST" id="confirm_reservation" action="{{ url('reservation/confirm') }}">
                                    @csrf
                                    <div class="passenger-detail-body">
                                        <div class="add-new-card">
                                            @if(!Auth::check())
                                                <div class="mrg-bot-30">
                                                    <div class="col-md-6 ol-sm-6">
                                                        <label>Customer Name</label>
                                                        <input class="form-control" value="{{ old('name') }}" required
                                                               type="text" name="name">
                                                    </div>
                                                    <div class="col-md-6 ol-sm-6">
                                                        <label>Customer Email</label>
                                                        <input class="form-control" value="{{ old('email') }}" required
                                                               type="text" name="email">
                                                    </div>
                                                    <div class="col-md-6 ol-sm-6">
                                                        <label>Customer Phone</label>
                                                        <input class="form-control" min="0" value="{{ old('phone') }}"
                                                               required type="number" name="phone">
                                                    </div>
                                                    <div class="col-md-6 ol-sm-6">
                                                        <label>Zipcode</label>
                                                        <input class="form-control" value="{{ old('zip_code') }}"
                                                               required type="text" name="zip_code">
                                                    </div>
                                                </div>
                                            @else
                                                <div class="mrg-bot-30">
                                                    <div class="col-md-6">
                                                        Name: {{ auth()->user()->first_name.' '.auth()->user()->last_name }}
                                                    </div>
                                                    <div class="col-md-6">
                                                        Email: {{ auth()->user()->email }}
                                                    </div>
                                                </div>
                                            @endif

                                            @if($location->extra_fields)
                                                <div class="mrg-bot-30">
                                                    @foreach($location->extra_fields as $f)
                                                        <div class="col-md-6 ol-sm-6">
                                                            <label>{{ $f->label }}</label>
                                                            <input class="form-control" required type="text"
                                                                   name="{{ $f->name }}">
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif

                                            @if(Session::get('reservation')['type']=="room")
                                                <div class="mrg-bot-30">
                                                    @for($i=1; $i<=Session::get('reservation')['room']; $i++)
                                                        <div class="col-md-6 ol-sm-6">
                                                            <label>Guest name in Room {{ $i }}</label>
                                                            <input class="form-control" required type="text"
                                                                   name="guests_name[]">
                                                        </div>
                                                    @endfor
                                                </div>
                                            @endif
                                        </div>

                                        @include('payment.add-card', ['sold_out'=> $sold_out])
                                    </div>
                                </form>

                                @if(!Auth::check())
                                    <hr>


                                    <div class="passenger-detail-body row">
                                        <div class="col-md-6 col-sm-6">
                                            <h4>Already have an account?</h4>
                                            <form method="POST" action="{{ route('login') }}">
                                                @csrf
                                                <label>Email</label>
                                                <input class="form-control" type="email" name="email"
                                                       placeholder="Enter Your Email" required>
                                                <label>Password</label>
                                                <input class="form-control" type="password" name="password"
                                                       placeholder="Enter Password" required>
                                                {{-- <a href="#">Forget Password?</a> --}}
                                                <label style="display: none;"><input type="checkbox" name="remember">
                                                    Remember me</label>
                                                <button type="submit" class="">Login</button>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>



                    <div class="col-md-4 col-sm-4 booking-sidebar hidden-xs">
                        <div class="sidebar-item">
                            <h4><i class="fa fa-bookmark"></i>Price Summary <a class="pull-right btn btn-sm btn-success"
                                                                               onclick="showModal();">Edit</a></h4>
                            <div class="sidebar-body">
                                @if($sold_out==1)
                                    <div class="text-center text-red">
                                        <p><b style="font-size: 18px;">Sold Out in selected dates</b></p>
                                    </div>
                                @endif
                                <div class="padd-bot-10">Check In
                                    <span class="pull-right">
										{{ Helpers::getStringDate($res['from'], 'Y-m-d H:i:s', 'd M Y h:i a') }}
									</span>
                                </div>
                                <div class="padd-bot-10">Check Out
                                    <span class="pull-right">
										{{ Helpers::getStringDate($res['to'], 'Y-m-d H:i:s', 'd M Y h:i a') }}
									</span>
                                </div>
                                <div class="padd-bot-10">Days of parking
                                    <span class="pull-right">
										{{ $res['number_of_days'] }}
									</span>
                                </div>
                                @if(isset($types->cost->warning))
                                    <div class="text text-red">
                                        <b>Note: {{ $types->cost->warning }}</b>
                                    </div>
                                @endif

                                <hr>
                                <div class="padd-bot-10">
                                    {{-- {{ $currency."".$types->price }} <span class="text-blue">x</span> {{ $types->number_of_days }} days --}}
                                    Subtotal
                                    <span class="pull-right">
                                        {{ $currency . number_format($types->cost->reservation->sub_total, 2) }}
									</span>
                                </div>
                                @foreach($types->cost->reservation->fees as $fee)
                                    @if($fee->id!=25)
                                        <div class="padd-bot-10">{{ $fee->name }}
                                            <span class="pull-right">
                                        {{ $currency . number_format($fee->total, 2) }}
									</span>
                                        </div>
                                    @endif
                                @endforeach

                                <div class="padd-bot-10">Service Fee
                                    <span class="pull-right">
										{{ $currency . number_format($res['service_fee'] ?? 0, 2) }}
									</span>
                                </div>
                                @if($types->cost->reservation->tax_total!=0)
                                    <div class="padd-bot-10">Taxes
                                        <span class="pull-right">
                                        {{ $currency."".$types->cost->reservation->tax_total }}
									</span>
                                    </div>
                                @endif
                                <hr>
                                <div class="padd-bot-10">Due at Location
                                    <span class="pull-right">
									 {{ $currency."".$types->cost->reservation->due_at_location }}
									</span>
                                </div>
                                <div class="padd-bot-10 font-20 text-blue">Due Now
                                    <span class="pull-right">
                                        {{ $currency . number_format($res['pay_now'], 2) }}
									</span>
                                </div>
                                <hr>

                                <div class="total text-blue">Grand Total
                                    <span class="pull-right">
                                        {{ $currency . number_format($res['grand_total'], 2) }}
									</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div id="passenger-info" class="tab-pane fade">
                    <div class="col-md-8 col-sm-8">
                        <div class="passenger-detail">
                            <h3>Guest Details</h3>
                            <div class="passenger-detail-body">
                                <form >
                                    <div class="col-md-6 ol-sm-6">
                                        <label>First Name</label>
                                        <input type="text" name="firstname" required class="form-control">
                                    </div>
                                    <div class="col-md-6 ol-sm-6">
                                        <label>Last Name</label>
                                        <input type="text" name="lastname" required class="form-control">
                                    </div>
                                    <div class="col-md-6 ol-sm-6">
                                        <label>Email</label>
                                        <input type="email" name="email" required class="form-control">
                                    </div>
                                    <div class="col-md-6 ol-sm-6">
                                        <label>Verify Email</label>
                                        <input type="email" name="verify_email" class="form-control">
                                    </div>
                                    <div class="col-md-6 ol-sm-6">
                                        <label>Country Code</label>
                                        <select name="countrycode" class="form-control">
                                            <option>+1 United States</option>
                                            <option>+1 Canada</option>
                                            <option>+44 United Kingdom</option>
                                            <option>+91 India</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 ol-sm-6">
                                        <label>Phone Number</label>
                                        <input type="text" name="phonenumber" class="form-control" required>
                                    </div>
                                    <div class="col-md-12">
                                        <label><input type="checkbox" name="alert"> Send me newsletters and updates</label>
                                    </div>
                                    <div class="text-center">
                                        <button type="submit">CONTINUE <i class="fa fa-chevron-right"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-4 booking-sidebar">
                        <div class="sidebar-item">
                            <h4><i class="fa fa-phone"></i>Need Help?</h4>
                            <div class="sidebar-body text-center">
                                <p>Need Help? Call us or drop a message. Our agents will be in touch shortly.</p>
                                <h2>+{{ $location->phone }}</h2>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
    <!-- END: BOOKING TAB -->
    <?php
        $from_time = Helpers::getStringDate($res['from'], 'Y-m-d H:i:s', 'h:i A');
        $to_time = Helpers::getStringDate($res['to'], 'Y-m-d H:i:s', 'h:i A')
    ?>
    <!-- Modal -->
    <div class="modal fade" id="dateModal" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content" style="max-width: 510px;">
                <div class="modal-header">
                    <button type="button" onclick="closeDateModal();" aria-label="Close" class="close"><span
                                aria-hidden="true">×</span></button>
                    <h5 class="modal-title">Select dates/times to continue</h5>
                </div>
                <div class="modal-body">
                    <div class="col-sm-12 col-xs-12" style="padding-top: 10px">
                        <label>Check In Date</label>
                        <div class="input-group">
                            <input type="text" required name="check_in_date" autocomplete="off" value="{{ Helpers::getStringDate($res['from'], 'Y-m-d H:i:s', 'm-d-Y') }}" class="form-control" id="check_in_date" placeholder="MM/DD/YYYY">
                            <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
                        </div>
                        <div class="red text-danger" id="check_in_date_msg"></div>
                    </div>
                      
                    <div class="col-sm-12 col-xs-12" style="padding-top: 10px">
                        <label>Check In Time </label>
                        <div class="input-group">
                            <select name="check_in_time" required id="check_in_time" class="form-control" placeholder="hh:mm A">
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
                            <span class="input-group-addon"><i class="fa fa-clock-o fa-fw"></i></span>
                        </div>
                        <div class="red text-danger" id="check_in_time_msg"></div>
                    </div>
                    
                    <div class="col-sm-12 col-xs-12" style="padding-top: 10px">
                        <label>Check Out Date</label>
                        <div class="input-group">
                            <input type="text" required name="check_out_date" autocomplete="off" value="{{ Helpers::getStringDate($res['to'], 'Y-m-d H:i:s', 'm-d-Y') }}" class="form-control" id="check_out_date" placeholder="MM/DD/YYYY">
                            <span class="input-group-addon"><i class="fa fa-calendar fa-fw"></i></span>
                        </div>
                        <div class="red text-danger" id="check_out_date_msg"></div>
                    </div>

                    <div class="col-sm-12 col-xs-12"  style="padding-top: 10px; padding-bottom: 20px;">
                        <label>Check Out Time </label>
                        <div class="input-group">
                            <select name="check_out_time" required id="check_out_time" class="form-control" placeholder="hh:mm A">
                                <option value="">hh:mm A</option>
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
                            <span class="input-group-addon"><i class="fa fa-clock-o fa-fw"></i></span>
                        </div>
                        <div class="red text-danger" id="check_out_time_msg"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn search-button btn transition-effect mrg-top-0" id="continue">Continue</button>
                    <button class="btn btn-light" onclick="closeDateModal();">Close</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('script')

    <script>
        @if(Auth::check())
        $('html, body').animate({
            scrollTop: $(".login-box").offset().top
        }, 1000);
        @endif

        function isCaptchaChecked() {
            return grecaptcha && grecaptcha.getResponse().length !== 0;
        }

        $('.re-captcha').hide();
        $('#confirm_booking').click(function () {
            if (isCaptchaChecked()) {
                if ($("#card_number").val() != "" && $("#cvc").val() != "") {
                    $("#confirm_booking").css("opacity", "0.5");
                    $("#confirm_booking").prop('disabled', true);
                    $("#confirm_booking").text('Processing....');
                    $("#confirm_text").text('Please wait, It will take a while to complete the process.');
                    $("#confirm_reservation").submit();
                }
            } else {
                $('.re-captcha').show();
                setTimeout(() => {
                    $('.re-captcha').hide();
                }, 10000);
                return false;
            }
        });

        function showModal() {
            $('#dateModal').modal("show");
        }

        function closeDateModal() {
            $('#dateModal').modal("hide");
        }

        $('#continue').click(function () {
            if ($('#check_in_date').val() == '') {
                $('#check_in_date').focus();
                $('#check_in_date_msg').text('Check in date required');
                return false;
            } else if ($('#check_in_time').val() == '') {
                $('#check_in_time').focus();
                $('#check_in_time_msg').text('Check in time required');
                return false;
            } else if ($('#check_out_date').val() == '') {
                $('#check_out_date').focus();
                $('#check_out_date_msg').text('Check out date required');
                return false;
            } else if ($('#check_out_time').val() == '') {
                $('#check_out_time').focus();
                $('#check_out_time_msg').text('Check out time required');
                return false;
            }
            else {
                var check_in = $('#check_in_date').val() +' '+ $('#check_in_time').val();
                var check_out = $('#check_out_date').val() +' '+ $('#check_out_time').val();
                var from_date =  $('#check_in_date').val();
                var to_date =  $('#check_out_date').val();
                var fromDate = new Date(from_date);
                var toDate = new Date(to_date);
                
                // Validate date inputs
                if (isNaN(fromDate.getTime()) || isNaN(toDate.getTime())) {
                    $('#check_in_msg').text('Please enter valid dates.');
                    return false;
                }

                // Compare dates
                if (toDate < fromDate) {
                    $('#check_in_msg').text('Please choose a check-out date same or after the check-in date.');
                    return false;
                }
                $("#continue").attr('disabled', true);
                var link = base_url + '/reservation/update-time?type_id=' + '{{ Request::query('type_id') }}' + '&check_in=' + check_in + '&check_out=' + check_out;
                window.location.href = link;
            }
        });

        function verifyCoupon() {
            $('#btn-coupon').text('Verifying...');
            let coupon = $('#coupon').val();
            $.ajax({
                type: "GET",
                url: "{{ url('verify-coupon') }}/" + coupon,
                success: function (response) {
                    if (response.status == 0) {
                        $('#btn-coupon').text('Verified');
                        $('#coupon_msg').html('<lable class="text-success">Congratulations! You will save $5 on your reservation.</label>');
                    } else {
                        $('#btn-coupon').text('Try Again!');
                        $('#coupon_msg').html('<lable class="text-danger">Sorry, The coupon code is not valid.</label>');
                    }
                },
                error: function (response) {
                },
            });
        }

    </script>
@endpush