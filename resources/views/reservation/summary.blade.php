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
                                            {{ $currency."".$types->cost->reservation->sub_total }}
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
                                            {{ $currency."".$res['pay_now'] }}
                                        </span>
                                    </div>
                                    <hr>

                                    <div class="total text-blue">Grand Total
                                        <span class="pull-right">
                                            {{ $currency."".$res['grand_total'] }}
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
										{{ $currency."".$types->cost->reservation->sub_total }}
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
                                <hr>
                                <div class="padd-bot-10">Due at Location
                                    <span class="pull-right">
									 {{ $currency."".$types->cost->reservation->due_at_location }}
									</span>
                                </div>
                                <div class="padd-bot-10 font-20 text-blue">Due Now
                                    <span class="pull-right">
										{{ $currency."".$res['pay_now'] }}
									</span>
                                </div>
                                <hr>

                                <div class="total text-blue">Grand Total
                                    <span class="pull-right">
										{{ $currency."".$res['grand_total'] }}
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
                    <div class="form-group">
                        <label for="from_date">Check-in Date/Time</label>
                        <div class="date-time-group">
                            <input type="text" required name="modal_check_in" id="modal_check_in" autocomplete="off"
                                   value="{{ Helpers::getStringDate($res['from'], 'Y-m-d H:i:s', 'm-d-Y H:i A') }}"
                                   class="form-control date hasDatepicker check_in" placeholder="DD/MM/YYYY">
                            <?php
                            $from_time = Helpers::getStringDate($res['from'], 'Y-m-d H:i:s', 'H:i');
                            $to_time = Helpers::getStringDate($res['to'], 'Y-m-d H:i:s', 'H:i')
                            ?>
                            {{--								<div class="time">--}}
                            {{--									<select id="from_time" class="form-control">--}}
                            {{--										@include('dropdown.time')--}}
                            {{--									</select>--}}
                            {{--								</div>--}}
                        </div>
                        <div class="red text-danger" id="check_in_msg"></div>
                        <!---->
                        <!---->
                    </div>
                    <div class="form-group">
                        <label for="to_date">Check-out Date/Time</label>
                        <div class="date-time-group">
                            <input type="text" required name="modal_check_out" id="modal_check_out" autocomplete="off"
                                   value="{{ Helpers::getStringDate($res['to'], 'Y-m-d H:i:s', 'm-d-Y H:i A') }}"
                                   class="form-control date hasDatepicker check_out" placeholder="DD/MM/YYYY">
                            {{--								<div class="time">--}}
                            {{--									<select id="to_time" class="form-control">--}}
                            {{--										@include('dropdown.time')--}}
                            {{--									</select>--}}
                            {{--								</div>--}}
                        </div>
                        <div class="red text-danger" id="check_out_msg"></div>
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
        var from_time = '{{ $from_time  }}';
        var to_time = '{{ $to_time  }}';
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
            $('#from_time').val(from_time);
            $('#to_time').val(to_time);
            $('#dateModal').modal("show");
        }

        function closeDateModal() {
            $('#dateModal').modal("hide");
        }

        $('#continue').click(function () {
            if ($('#modal_check_in').val() == '') {
                $('#modal_check_in').focus();
                $('#check_in_msg').text('Check in date/time required');
                return false;
            } else if ($('#modal_check_out').val() == '') {
                $('#modal_check_out').focus();
                $('#check_out_msg').text('Check out date/time required');
                return false;
            }
                // else if($('#from_time').val()==''){
                // 	$('#from_time').focus();
                // 	$('#check_in_msg').text('Check in time required');
                // 	return false;
                // }else if($('#to_time').val()==''){
                // 	$('#to_time').focus();
                // 	$('#check_out_msg').text('Check out time required');
                // 	return false;
            // }
            else {
                // var check_in=$('#modal_check_in').val()+' '+$('#from_time').val();
                // var check_out=$('#modal_check_out').val()+' '+$('#to_time').val();

                var check_in = $('#modal_check_in').val();
                var check_out = $('#modal_check_out').val();

                var now = new Date();
                if (Date.parse(check_in) - Date.parse(new Date()) < 0) {
                    $('#check_in_msg').text('Please choose date after ' + now.toLocaleString());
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