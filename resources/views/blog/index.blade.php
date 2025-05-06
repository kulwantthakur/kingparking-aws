@extends('layouts.master')

@section('content')

<!-- BEGIN: PAGE TITLE SECTION -->
<section>
    <!-- START: PAGE TITLE -->
    <div class="row page-title">
        <div class="container clear-padding text-center flight-title">
            <h3>BLOG</h3>
            <h4 class="thank">Latest Blogs</h4>
        </div>
    </div>
    <!-- END: PAGE TITLE -->
</section>
<!-- END: PAGE TITLE SECTION -->

<!-- BEGIN: CONTENT SECTION -->
<section>
    <!-- START: POST LISTING -->
    <div class="row">
        <div class="container clear-padding">
            <div>
                <div class="col-md-12">
                    @foreach($blogs as $blog)
                        <div class="post-wrapper">
{{--                        <img src="assets/images/bg-image.jpg" alt="cruise">--}}
                        <div class="post-body">
                            <h3><a class="text-blue" target="_blank" href="{{route('blogs.show', ['blog'=>$blog->id])}}" >{{ $blog->title }}</a></h3><hr>
                            <p>{!! Str::words($blog->blog, 150, '...') !!}</p>
                        </div>
                        <div class="post-footer">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <h5>{{ \Carbon\Carbon::createFromDate($blog->created_at)->diffForHumans()  }}  By Admin</h5>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-6 read-more clear-padding">
                                <a target="_blank" href="{{route('blogs.show', ['blog'=>$blog->id])}}" class="pull-right">READ MORE</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <!-- END: POST LISTING -->
</section>
<!-- END: CONTENT SECTION -->

@endsection