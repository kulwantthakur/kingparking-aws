@extends('layouts.master')

@section('content')
	<!-- START: ROOM GALLERY -->
	<div class="row hotel-detail">
		<div class="container">
			<div class="main-content col-md-8">

				<div class="row">
					<p class="text-blue font-20"><b>King Parking</b></p>
					<h3 class="tab-heading">{{ $location->name }}</h3>
					<p class="text-blue font-20">{{ $location->address }}</p>

					<div class="row">
						<a href="{{ url('reservation/parking')."?".request()->getQueryString() }}">
						<div class="select_type_button">
							<div class="price pull-left">
									{{ Helpers::getCurrency($location->currency_code)."".$location->price }}
									<br>
									PER DAY
							</div>
							<div class="pull-right">
							<div class="font-15 mrg-top-15">BOOK NOW ></div>
							</div>
						</div>
						</a>
					</div>
				</div>
				

				<div id="room-gallery" class="carousel slide" data-ride="carousel">
					<ol class="carousel-indicators">
						{{-- <?php $i=0; ?>
						@foreach($location->photos as $p)
						<li data-target="#room-gallery" data-slide-to="{{ $i }}" class="@if($loop->first) {{ 'active' }} @endif"></li>
						<?php $i++; ?>
						@endforeach --}}

						<li data-target="#room-gallery" data-slide-to="0" class="active"></li>

					</ol>
					<div class="carousel-inner" role="listbox">
						{{-- @foreach($location->photos as $p)
						<div class="item @if($loop->first) {{ 'active' }} @endif">
							<img src="{{ $p->filename }}" alt="images" style="width: 100%; height: 400px;">
						</div>
						@endforeach --}}

						<div class="item active">
							<img src="{{ asset('assets/images/location')."/".$location->image }}" alt="images" style="width: 100%; height: 400px;">
						</div>
					</div>
					<a class="left carousel-control" href="#room-gallery" role="button" data-slide="prev">
						<span class="fa fa-chevron-left" aria-hidden="true"></span>
						<span class="sr-only">Previous</span>
					</a>
					<a class="right carousel-control" href="#room-gallery" role="button" data-slide="next">
						<span class="fa fa-chevron-right" aria-hidden="true"></span>
						<span class="sr-only">Next</span>
					</a>
				</div>
				
				<div class="room-complete-detail">
					<ul class="nav nav-tabs">
						<li class="active"><a data-toggle="tab" href="#overview"><i class="fa fa-bolt"></i> <span>Overview</span></a></li>
						{{-- <li><a data-toggle="tab" href="#ammenties">
							<i class="fa fa-building"></i>
							<span>Ammenties</span></a></li> --}}
						{{-- <li><a data-toggle="tab" href="#review"><i class="fa fa-comments"></i> <span>Reviews</span></a></li> --}}
						{{-- <li><a data-toggle="tab" href="#write-review"><i class="fa fa-edit"></i> <span>Write Review</span></a></li> --}}
					</ul> 
					<div class="tab-content">
						<div id="overview" class="tab-pane fade in active">

							<h3 class="tab-heading">Description</h3><hr>
							<p>{!! $location->description !!}</p>

							<h3 class="tab-heading">Shuttle Info</h3><hr>
							<p>{!! $location->shuttle_info_summary !!}</p>
							<p>{!! $location->shuttle_info_details !!}</p>

							{{-- <h3 class="tab-heading">Conditions</h3><hr>
							<p>{!! $location->special_condition !!}</p> --}}

							{{-- <h3 class="tab-heading" id="reviews">Reviews</h3><hr>
							<div class="guest-review">
								<?php $dark_review="dark-review"; ?>
								@foreach(Helpers::getReviews($location->id) as $review)
								<div class="individual-review {{ $dark_review }}">
									<h4>{{ $review->author_name }} <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i>
									</h4>
									<div>{{ \Carbon\Carbon::parse($review->review_date)->diffForHumans() }}</div>
									<p>{{ $review->review_text }}</p>
								</div>
								<div class="clearfix"></div>
								<?php
								if($dark_review=="")
									$dark_review="dark-review";
								else
									$dark_review="";
								 ?>
								@endforeach
							</div> --}}
						</div>	

						<div id="ammenties" class="tab-pane fade">
							<div class="ammenties-4">
								<h4 class="tab-heading">Ammenties</h4>
								{{-- @foreach($location->amenities as $am)
								@if($am->type!="room")
								<div class="col-md-4 col-xs-6">
									<p><i class="fa fa-check-square-o"></i>{{ $am->display_name }}</p>
								</div>
								@endif
								@endforeach --}}
							</div>
						</div>

						<div id="write-review" class="tab-pane fade">
							<h4 class="tab-heading">Write A Review</h4>
							<form >
								<label>Review Title</label>
								<input type="text" class="form-control" name="review-titile" required>
								<label for="comment">Comment</label>
								<textarea class="form-control" rows="5" id="comment"></textarea>
								<label>Rate out of 5</label>
								<input type="text" class="form-control" name="value-for-money">
								
								<div class="text-center">
									<button type="submit" class="btn btn-default submit-review">Submit</button>
								</div>
							</form>
						</div>

					</div>
				</div>
			</div>
			<div class="col-md-4 hotel-detail-sidebar">
				<div class="col-md-12 sidebar-wrapper clear-padding">
					{{-- <div class="map sidebar-item">
						<h5><i class="fa fa-map-marker"></i> {{ $location->address.', '.$location->city.', '.$location->state->name.', '.$location->zip_code.', '.$location->country->name  }}</h5>
						<iframe class="hotel-map" src="https://www.google.com/maps/embed/v1/place?q=place_id:ChIJG1usnet4BTkRzQqb_Ys-JOg&amp;key=AIzaSyB6hgZM-ruUqTPVUjXGUR-vv7WRqc4MXjY"></iframe>
					</div> --}}

					<div class="contact sidebar-item">
						<h4><i class="fa fa-info"></i> Special Conditions</h4>
						<div class="sidebar-item-body">
							<p>{!! $location->special_condition !!}</p>
						</div>
					</div>

					{{-- <div class="contact sidebar-item">
						<h4><i class="fa fa-info"></i> Cancellation Policy</h4>
						<div class="sidebar-item-body">
							@foreach($location->cancellation_policies as $cp)
							@if($cp->type=="parking")
							<p>Cancel Before Number of days: {{ $cp->number_of_days }}</p>
							<p>Percentage: {{ $cp->percentage }}%</p>
							@endif
							@endforeach
						</div>
					</div> --}}

				</div>
			</div>
		</div>
	</div>
<!-- END: ROOM GALLERY -->

	@include('modals.date-modal')

@endsection
@push('script')
	<script>
		{{--function showModal(id) {--}}
		{{--		if (go_to == 'detail') {--}}
		{{--			let from_date = $('#modal_check_in').val() != "" ? $('#modal_check_in').val() : '<?= date("m-d-Y") ?>';--}}
		{{--			let to_date = $('#modal_check_out').val() != "" ? $('#modal_check_out').val() : '<?= date("m-d-Y") ?>';--}}

		{{--			let from_time = $('#from_time').val() != "" ? $('#from_time').val() : '<?= $check_in_time ?>';--}}
		{{--			let to_time = $('#to_time').val() != "" ? $('#to_time').val() : '<?= $check_out_time ?>';--}}

		{{--			let check_in = from_date + ' ' + from_time;--}}
		{{--			let check_out = to_date + ' ' + to_time;--}}

		{{--			let queryString = 'location=' + $('#location_id').val() + '&check_in=' + check_in + '&check_out=' + check_out + '&type=parking&go_to=' + $('#go_to').val();--}}
		{{--			let link = base_url + '/reservation/detail?' + queryString;--}}
		{{--			if (api == 0) {--}}
		{{--				link = base_url + '/reservation/parking-detail?' + queryString;--}}
		{{--			}--}}
		{{--			window.location.href = link;--}}
		{{--		} else {--}}
		{{--			openModal('dateModal');--}}
		{{--		}--}}
		{{--}--}}

		{{--$('#continue').click(function () {--}}
		{{--	if ($('#modal_check_in').val() == '') {--}}
		{{--		$('#modal_check_in').focus();--}}
		{{--		$('#check_in_msg').text('Check in date/time required');--}}
		{{--		return false;--}}
		{{--	} else if ($('#modal_check_out').val() == '') {--}}
		{{--		$('#modal_check_out').focus();--}}
		{{--		$('#check_out_msg').text('Check out date/time required');--}}
		{{--		return false;--}}
		{{--	} else if ($('#from_time').val() == '') {--}}
		{{--		$('#from_time').focus();--}}
		{{--		$('#check_in_msg').text('Check in time required');--}}
		{{--		return false;--}}
		{{--	} else if ($('#to_time').val() == '') {--}}
		{{--		$('#to_time').focus();--}}
		{{--		$('#check_out_msg').text('Check out time required');--}}
		{{--		return false;--}}
		{{--	} else {--}}
		{{--		let check_in = $('#modal_check_in').val() + ' ' + $('#from_time').val();--}}
		{{--		let check_out = $('#modal_check_out').val() + ' ' + $('#to_time').val();--}}

		{{--		let now = new Date();--}}
		{{--		if (Date.parse(check_in) - Date.parse(new Date()) < 0) {--}}
		{{--			$('#check_in_msg').text('Please choose date after ' + now.toLocaleString());--}}
		{{--			return false;--}}
		{{--		}--}}
		{{--		$("#continue").attr('disabled', true);--}}

		{{--		let queryString = 'location=' + $('#location_id').val() + '&check_in=' + check_in + '&check_out=' + check_out + '&type=parking&go_to=' + $('#go_to').val();--}}
		{{--		let link = base_url + '/reservation/detail?' + queryString;--}}
		{{--		if ($('#api_location').val() == 0) {--}}
		{{--			link = base_url + '/reservation/parking-detail?' + queryString;--}}
		{{--		}--}}
		{{--		window.location.href = link;--}}
		{{--	}--}}
		{{--});--}}
	</script>
@endpush
