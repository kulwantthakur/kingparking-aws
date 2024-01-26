@extends('layouts.master')

@section('content')
    <!-- BEGIN: PAGE TITLE SECTION -->
    <section>
        <!-- START: PAGE TITLE -->
        <div class="row">
            <img class="cover_image img-responsive" src="{{ asset('assets/images/terms_condition.jpeg') }}">
        </div>
        <!-- END: PAGE TITLE -->
    </section>
    <!-- END: PAGE TITLE SECTION -->

    <!-- BEGIN: CONTENT SECTION -->
    <section>
        <!-- START: ABOUT-US -->
        <div class="row about-intro">
            <div class="container clear-padding">
                <div class="col-md-12 col-sm-12">
                    <h2 class="text-blue">{{ $blog->title  }}</h2>
                    <p>{!! $blog->blog !!}</p>
                </div>

            </div>
        </div>
        <!-- END: ABOUT-US -->
    </section>
    <!-- END: CONTENT SECTION -->
    @include('plugins.ckEditor')
@endsection