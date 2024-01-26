@extends('admin.layouts.master')

@section('content')

    <div class="container-fluid">
        <div class="row bg-title">
            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                <h4 class="page-title">Blog</h4></div>
            <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
                <ol class="breadcrumb">
                    <li><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
                    <li><a href="{{ url('admin/locations') }}">Blogs</a></li>
                    <li class="active">Create Blog</li>
                </ol>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="white-box">
                    <h3 class="box-title text-center">Create Blog</h3>
                    <hr>

                    <form class="form-horizontal form-material" method="POST" action="{{ route('admin.blogs.store') }}">
                        @csrf

                        <div class="form-group">
                            <label class="col-md-12">Title</label>
                            <div class="col-md-12">
                                <input type="text" name="title" placeholder="Title"
                                       class="form-control form-control-line">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-12">Blog</label>
                            <div class="col-md-12">
                                <textarea id="editor" name="blog" placeholder="Blog Description"
                                          class="form-control form-control-line">

                                </textarea>
                            </div>
                        </div>


                        <div class="form-group">
                            <div class="col-sm-12">
                                <button class="btn btn-success">Create</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    @include('plugins.ckEditor')
@endsection