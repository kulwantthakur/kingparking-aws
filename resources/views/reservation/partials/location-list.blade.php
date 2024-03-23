{{--Own locations--}}
@foreach($locations as $d)
    @php($sold_out=0)
    <div class="hotel-list-view">
        <div class="wrapper">
            <div class="col-md-4 col-sm-6 col-xs-4 switch-img clear-padding">
                <img src="{{ asset('assets/images/location')."/".$d->image }}" alt="parking">
            </div>
            <div class="col-md-6 col-sm-6 col-xs-8 hotel-info">
                <div>
                    <div class="hotel-header">
                        <a class="location_name" href="javascript:void(0);"
                           onclick="showModal(<?php echo $d->id ?>, <?php echo $sold_out ?>, 'detail', 0)"
                           id="{{ $d->id }}">
                            @if(app()->isProduction())
                                <span>King Parking</span>
                            @else
                                <span>{{ $d->name }}</span>
                            @endif
                        </a>
                        <div>
                                <?php
                                /* if(!isset($_GET['type'])){
                                    $detail_url='javascript:void(0)';
                                }else{
                                    $detail_url=($link==''? 'javascript:void(0)':$link);
                                    //$detail_url=($link==''? 'javascript:void(0)':$link.'#reviews');
                                }*/
                                $review_count = $reviews = Helpers::getReviews($d->id)->count();
                                ?>
                            @if($review_count>0)
                                <a href="javascript:void(0)" onclick="openReviewModal({{ $d->id  }})">
                                    <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                            class="fa fa-star"></i><i class="fa fa-star"></i>
                                    <span> ({{ $review_count }})</span>
                                </a>
                            @else
                                <a href="javascript:void(0)" onclick="javascript:void(0)">
                                    {{-- <i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i>
                                    <span> ({{ $review_count }})</span> --}}
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="mrg-5 font-13 hidden-xs">
                        {{ $d->address }}
                        {{-- <a href="javascript:void(0);" onclick="showModal(<?php echo $d->id ?>, <?php echo $sold_out ?>, 'detail')">

                        </a> --}}
                    </div>

                    <div class="hotel-desc padd-l-5">
                        <span class="hidden-xs"><b>Type:</b> Parking<br></span>
                        <b class="text-success">Free Shuttle</b><br>
                        <p class="mrg-0">
                                <?php
                                /*$loc=App\Models\Location::where('location_id', $d->id)->first();
                                if(!empty($loc->distance)){
                                    echo $loc->distance.' '.$loc->distance_type.' from airport';
                                }*/
                                echo Helpers::calculate_distance($airport->lat, $airport->lng, $d->latitude, $d->longitude, $unit = 'M') . ' mi from airport';
                                ?>
                        </p>
{{--                        <p style="color: green;"><b>Available spots:</b> Available</p>--}}
                        <span class="hidden-xs">
                            <div class="amenities"><i class="fa fa-check"></i> Security</div>
                            <div class="amenities"><i class="fa fa-check"></i> 24/7 Front Desk</div>
                            <div class="amenities"><i class="fa fa-check"></i> Free Internet/Wifi</div>
                        </span>
                    </div>

                    <div><a href="javascript:void(0);"
                                               onclick="showModal(<?php echo $d->id ?>, <?php echo $sold_out ?>, 'detail', 0)">
                            More Details <i class="fa fa-arrow-right"></i></a></div>

                </div>
            </div>
            <div class="clearfix visible-sm-block"></div>
            <div class="col-md-2 col-xs-12 rating-price-box text-center clear-padding">
                <div class="rating-box">
                    <div class="tripadvisor-rating">
                        <img src="assets/images/tripadvisor.png" alt="cruise"><span>4.5/5.0</span>
                    </div>
                    <div class="user-rating">
                        <img src="{{ url('assets/images/logo/logo_blue_bg.png') }}" alt="parking">
                    </div>
                </div>
                <div class="room-book-box"
                     onclick="showModal(<?php echo $d->id ?>, <?php echo $sold_out ?>, 'summary', 0)" id="{{ $d->id }}">
                    <div class="price">
                        @if(!empty($d->price))
                            <h5>{{ Helpers::getCurrency($d->currency_code).number_format($d->price, 2) }}/Per Day</h5>
                        @endif
                    </div>
                    <div class="book">
                        @if($sold_out)
                            <a style="opacity: 0.5;" href="javascript:void(0)" disabled="disabled">Sold Out</a>
                        @else
                            <a href="javascript:void(0)">PARK HERE</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach

{{--Api Locations--}}
@foreach($api_locations as $d)
        <?php
        $cruise = $airport->cruise;
        if (isset($request['cruise'])) {
            $cruise = $request['cruise'];
        }

        $loc = \App\Models\Location::where('location_id', $d->location->id)
            ->first();
        if (($loc && $loc->cruise != $cruise) || is_null($loc)) {
            continue;
        }

        // if(!is_null($loc)){
        //     $loc->airport_id = $airport->id;
        //     $loc->save();
        // }

        /*$link=url('reservation/detail').'?location='.$d->location->id.'&check_in='.Request::query('check_in').'&check_out='.Request::query('check_out').'&spots='.Request::query('spots').'&room='.Request::query('room').'&guests='.Request::query('guests').'&type='.Request::query('type');
        if((Request::get('type')=="parking" && @$d->cost->reservation->parking_sold_out) || (Request::get('type')=="room" && @$d->cost->reservation->room_sold_out)){
            $link="";
        }*/

        $sold_out = 0;
        $type = empty(Request::get('type')) === true ? 'parking' : Request::get('type');
        if (($type == "parking" && @$d->cost->reservation->parking_sold_out) || @$d->location->id == 45 || @$loc->sold_out) {
            $sold_out = 1;
        }
        ?>


    {{-- api locations --}}
    <div class="hotel-list-view">
        <div class="wrapper">
            <div class="col-md-4 col-sm-6 col-xs-4 switch-img clear-padding">
                @if(!empty($d->location->photos))
                    @if($d->location->id==35)
                        <img src="{{ isset($d->location->photos[0]) ? $d->location->photos[0]->filename : "" }}"
                             alt="parking">
                    @else
                        <img src="{{ isset($d->location->photos[1]) ? $d->location->photos[1]->filename : $d->location->photos[0]->filename }}"
                             alt="parking">
                    @endif
                @endif
            </div>
            <div class="col-md-6 col-sm-6 col-xs-8 hotel-info">
                <div class="padd-top-10">
                    <div class="hotel-header">
                        <a class="location_name" href="javascript:void(0);"
                           onclick="showModal(<?php echo $d->location->id ?>, <?php echo $sold_out ?>, 'detail', 1)"
                           id="{{ $d->location->id }}">
                            @if(app()->isProduction())
                                <span>King Parking</span>
                            @else
                                <span>{{ $d->location->name }}</span>
                            @endif
                        </a>
                        <div>
                                <?php
                                /* if(!isset($_GET['type'])){
                                    $detail_url='javascript:void(0)';
                                }else{
                                    $detail_url=($link==''? 'javascript:void(0)':$link);
                                    //$detail_url=($link==''? 'javascript:void(0)':$link.'#reviews');
                                }*/
                                $review_count = $reviews = Helpers::getReviews($d->location->id)->count();
                                ?>
                            @if($review_count>0)
                                <a href="javascript:void(0)" onclick="openReviewModal({{ $d->location->id  }})">
                                    <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                            class="fa fa-star"></i><i class="fa fa-star"></i>
                                    <span> ({{ $review_count }})</span>
                                </a>
                            @else
                                <a href="javascript:void(0)" onclick="javascript:void(0)">
                                    {{-- <i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i>
                                    <span> ({{ $review_count }})</span> --}}
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="mrg-5 font-13 hidden-xs">
                        {{ str_replace($d->location->zip_code, '', $d->location->address) }}
                        - {{ $d->location->zip_code }}
                        {{-- <a href="javascript:void(0);" onclick="showModal(<?php echo $d->location->id ?>, <?php echo $sold_out ?>, 'detail')">

                        </a> --}}
                    </div>
                    <div class="hotel-desc padd-l-5">
                        <span class="hidden-xs"><b>Type:</b> {{ $d->type_name }}<br></span>
                        @if($loc->shuttle_available==="1")
                            <b class="text-success">Free Shuttle</b><br>
                        @elseif ($loc->shuttle_available==="2")
                            <b class="text-success">Shuttle Available</b><br>
                        @else
                            <b class="text-danger">No Shuttle</b><br>
                        @endif
                        <p class="mrg-0">
                                <?php
                                /*$loc=App\Models\Location::where('location_id', $d->location->id)->first();
                                if(!empty($loc->distance)){
                                    echo $loc->distance.' '.$loc->distance_type.' from airport';
                                }*/
                                echo Helpers::calculate_distance($airport->lat, $airport->lng, $d->location->latitude, $d->location->longitude, $unit = 'M') . ' mi from airport';
                                ?>
                        </p>
                        @if(!empty($d->cost))
                            <p class="mrg-0" style="color: green;">
                                @if($type=="room" && $sold_out==0)
                                    <b>Available rooms:</b> {{ $d->cost->reservation->available_rooms }}
                                @elseif($type=="parking" && $sold_out==0)
                                    <b>Available spots:</b> {{ $d->cost->reservation->available_spots }}
                                @endif
                            </p>
                        @endif

                        @if($d->location->amenities)
                            @foreach($d->location->amenities as $am)
                                <div class="amenities hidden-xs"><i class="fa fa-check"></i> {{ $am->display_name }}</div>
                            @endforeach
                        @endif

                    </div>

                    <div><a href="javascript:void(0);"
                                               onclick="showModal(<?php echo $d->location->id ?>, <?php echo $sold_out ?>, 'detail', 1)">More
                            Details <i class="fa fa-arrow-right"></i></a></div>
                </div>
            </div>
            <div class="clearfix visible-sm-block"></div>
            <div class="col-md-2 col-xs-12 rating-price-box text-center clear-padding">
                <div class="rating-box">
                    <div class="tripadvisor-rating">
                        <img src="assets/images/tripadvisor.png" alt="cruise"><span>4.5/5.0</span>
                    </div>
                    <div class="user-rating">
                            <?php
                            /* if(!isset($_GET['type'])){
                                $detail_url='javascript:void(0)';
                            }else{
                                $detail_url=($link==''? 'javascript:void(0)':$link);
                                //$detail_url=($link==''? 'javascript:void(0)':$link.'#reviews');
                            }*/
                            // $review_count=App\Models\Review::where('location_id', $d->location->id)->count();
                            ?>
                        {{-- @if($review_count)
                            <a href="javascript:void(0)" onclick="openReviewModal({{ $d->location->id  }})">
                                <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><br>
                                <span>Reviews ({{ $review_count }})</span>
                            </a>
                            @else
                            <a href="javascript:void(0)" onclick="javascript:void(0);">
                                <i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><i class="fa fa-star-o"></i><br>
                                <span>Reviews ({{ $review_count }})</span>
                            </a>
                            @endif --}}
                        <img src="{{ url('assets/images/logo/logo_blue_bg.png') }}" alt="parking">
                    </div>
                </div>
                <div class="room-book-box"
                     onclick="showModal(<?php echo $d->location->id ?>, <?php echo $sold_out ?>, 'summary', 1)"
                     id="{{ $d->location->id }}">
                    <div class="price">
                        @if(!empty($d->cost->rates))
                            <h5>{{ Helpers::getCurrency($loc->currency_code).number_format($d->cost->rates[0]->price, 2) }}/Per Day</h5>
                        @endif
                    </div>
                    <div class="book">
                        @if(empty($d->cost) || $sold_out==1)
                            <a style="opacity: 0.5;" href="javascript:void(0)" disabled="disabled">Sold Out</a>
                        @else
                            <a href="javascript:void(0)">PARK HERE</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

@endforeach