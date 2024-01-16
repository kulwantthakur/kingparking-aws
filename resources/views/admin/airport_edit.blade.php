@extends('admin.layouts.master')

@section('content')

<div class="container-fluid">
 <div class="row bg-title">
    <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
        <h4 class="page-title">Airport</h4> </div>
        <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
            <ol class="breadcrumb">
                <li><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
                <li><a href="{{ url('admin/locations') }}">Airports</a></li>
                <li class="active">Edit Airport</li>
            </ol>
        </div>
    </div>
    
    <div class="row">
        <div class="col-sm-12">
            <div class="white-box">
                <h3 class="box-title text-center">Edit Airport</h3><hr>

                <form class="form-horizontal form-material" method="POST" action="{{ url('admin/airport')."/".Request::segment(3) }}">
                    @csrf
                    <div class="form-group">
                        <label class="col-md-12">Name</label>
                        <div class="col-md-12">
                            <input type="text" required name="name" value="{{ $data->name }}" placeholder="Airport Name" readonly="readonly" class="form-control form-control-line"> 
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-12">Page Title</label>
                        <div class="col-md-12">
                            <input type="text" required name="title" value="{{ $data->title }}" autofocus placeholder="Airport title" class="form-control form-control-line"> 
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-12">Meta Title</label>
                        <div class="col-md-12">
                            <input type="text" required name="meta_title" value="{{ $data->meta_title }}" placeholder="Meta Title" class="form-control form-control-line"> 
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-12">Meta Description</label>
                        <div class="col-md-12">
                            <input type="text" required name="description" value="{{ $data->description }}" placeholder="Airport title" class="form-control form-control-line"> 
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-12">H2 Text</label>
                        <div class="col-md-12">
                            <input type="text" required name="h2" value="{{ $data->h2 }}" placeholder="Airport H2" class="form-control form-control-line"> 
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-12">Airport Description</label>
                        <div class="col-md-12">
                            <textarea rows="10" name="blog" placeholder="Airport Description" class="form-control form-control-line">{{ $data->blog }}</textarea>
                        </div>
                    </div>


                        <div class="form-group">
                            <label for="example-email" class="col-md-12">Cruise</label>
                            <div class="col-md-12">
                                <label class="switch">
                                  <input name="cruise" type="checkbox" 
                                  @if($data->cruise) {{ "checked" }} @endif >
                                  <span class="slider round"></span>
                              </label>
                          </div>
                      </div>
                      <div class="form-group">
                        <div class="col-sm-12">
                            <button class="btn btn-success">Update</button>
                        </div>
                       </div>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection