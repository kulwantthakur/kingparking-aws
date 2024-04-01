@extends('layouts.master')

@section('content')

    @include('reservation.partials.change-search')

    <!-- START: LISTING AREA-->
    <div class="row">
        <div class="container">
			@if(is_null($api_locations) && is_null($locations))
				<div class="col-md-12">
					<div class="hotel-list-view">
						<h3 class="text-center text-blue"><b>No result found<b></h3>
						<p class="text-center">Please change the dates to see the different results</p>
					</div>
					<br>
				</div>
			@elseif($errors->any() || Session::has('msg'))
				<div class="col-md-12">
					<div class="hotel-list-view">
						<h3 class="text-center text-blue"><b>No result found</b></h3>
						<div class="text-center text-danger">{{ Session::get('msg')[1] }}</div>
					</div>
					<br>
				</div>
            @elseif(!is_null($api_locations) && !is_null($locations))
                <!-- START: FILTER AREA -->
                <div class="col-md-3 clear-padding" style="display: none;">
                    <div class="filter-head text-center">
                        <h4>{{ (count($api_locations) > 0 || count($locations) > 0) }} Result Found Matching Your
                            Search.</h4>
                    </div>
                    <div class="filter-area">
                        <div class="price-filter filter">
                            <h5><i class="fa fa-usd"></i> Price</h5>
                            <p>
                                <label></label>
                                <input type="text" id="amount" readonly>
                                <input type="hidden" value="{{ Request::get('price') }}" id="price_range">
                            </p>
                            <div id="price-range"></div>
                        </div>

                        {{-- <div class="star-filter filter">
                            <h5><i class="fa fa-star"></i> Star</h5>
                            <ul>
                                <li><input type="checkbox"> <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></li>
                                <li><input type="checkbox"> <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></li>
                                <li><input type="checkbox"> <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></li>
                                <li><input type="checkbox"> <i class="fa fa-star"></i><i class="fa fa-star"></i></li>
                                <li><input type="checkbox"> <i class="fa fa-star"></i></li>
                                <li><input type="checkbox"> <i class="fa fa-star"></i> Any</li>
                            </ul>
                        </div>
                        <div class="facilities-filter filter">
                            <h5><i class="fa fa-list"></i> Hotel Facilities</h5>
                            <ul>
                                <li><input type="checkbox"> <i class="fa fa-wifi"></i> Wifi</li>
                                <li><input type="checkbox"> <i class="fa fa-beer"></i> Bar</li>
                                <li><input type="checkbox"> <i class="fa fa-cutlery"></i> Restaurant</li>
                                <li><input type="checkbox"> <i class="fa fa-coffee"></i> Coffee</li>
                                <li><input type="checkbox"> <i class="fa fa-wifi"></i> Wifi</li>
                                <li><input type="checkbox"> <i class="fa fa-beer"></i> Bar</li>
                            </ul>
                        </div> --}}
                    </div>
                </div>
                <!-- END: FILTER AREA -->

                <!-- START: INDIVIDUAL LISTING AREA -->
                <div class="row">
                    <div class="col-md-10 hotel-listing clear-padding">
                        <div class="clearfix"></div>
                        <!-- START: Location LIST VIEW -->
                        <div class="switchable col-md-12 clear-padding">
                            @if(!isset($_GET['type']) || Request::get('type')=='parking')
                                <h1 style="margin-top: 50px; margin-left: 20px; font-size: 30px;">Parking
                                    at {{ $airport->name }}</h1>
                                <hr>
                            @endif

                            @include('reservation.partials.location-list', ['request'=>Request::all()])

                        </div>
                        <!-- END: Location LIST VIEW -->

                        <div class="clearfix"></div>
                        <!-- START: PAGINATION -->
                        <div class="bottom-pagination display-none">

                        </div>
                        <!-- END: PAGINATION -->
                    </div>
                </div>
                <!-- END: INDIVIDUAL LISTING AREA -->
            @endif


            <div class="col-md-10">
                <h2>{{ $airport->h2 }}</h2>
                <hr>
                <p>
                    {!! nl2br(e($airport->blog)) !!}
                </p>
            </div>


        </div>
    </div>





    <!-- END: LISTING AREA -->
    @include('modals.date-modal')
    @include('modals.review-modal')

    </div>

@endsection

@include('reservation.partials.script')