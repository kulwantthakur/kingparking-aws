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
                <h4 class="page-title">All Blogs</h4> </div>
            <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
                <a href="{{ url('admin/getlocations') }}" class="btn btn-danger pull-right m-l-20 hidden-xs hidden-sm waves-effect waves-light"><i class="fa fa-refresh"></i> Sync
                </a>
                <ol class="breadcrumb">
                    <li><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
                    <li class="active">All Blogs</li>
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
                    <div class="card-header">
                        <h3 class="box-title">All Blogs</h3>
                        <a class="btn btn-danger" href="{{route("admin.blogs.create")}}">
                            Create Blog
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($items as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>
                                    <td>{{ $item->title }}</td>
                                    <td>
                                        <a href="{{ route('admin.blogs.edit', ['blog'=>$item->id]) }}"><i class="fa fa-edit"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>

{{--                        {{ $items->render("pagination::default") }}--}}
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection