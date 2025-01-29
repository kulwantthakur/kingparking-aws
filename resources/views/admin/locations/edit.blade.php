@extends('admin.layouts.master')

@section('content')

    <div class="container-fluid">
        <div class="row bg-title">
            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                <h4 class="page-title">Location</h4></div>
            <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
                <ol class="breadcrumb">
                    <li><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
                    <li><a href="{{ url('admin/locations') }}">Locations</a></li>
                    <li class="active">Edit Location</li>
                </ol>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="white-box">
                    <h3 class="box-title text-center">Edit Location</h3>
                    <hr>

                    <form class="form-horizontal form-material" method="POST"
                          action="{{ route('admin.locations.update', ['location'=>Request::segment(3)]) }}">
                        @csrf
                        @method('put')
                        <div class="form-group">
                            <label class="label-control">Select Airport</label>
                            <select name="airport_id" class="form-control select2">
                                @foreach ($airports as $airport)
                                    <option @if($airport->id==$location->airport_id)
                                                {{ 'selected' }}
                                            @endif value="{{ $airport->id }}">{{ $airport->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @if($location->api_location==0)
                            <div class="form-group">
                                <label class="col-md-12">{{ $location->name }} Price Per Day</label>
                                <div class="col-md-12">
                                    <input type="text" required name="price" value="{{ $location->price }}"
                                           placeholder="Location Price" class="form-control form-control-line"></div>
                            </div>
                        @endif

                        <div class="form-group">
                            <label class="col-md-12">Email Address</label>
                            <div class="col-md-12">
                                <input type="email" required name="email" value="{{ $location->email ?? '' }}"
                                       placeholder="Enter email" class="form-control form-control-line">
                                       @error('email')<span class="text-danger">{{ $message }}</span>@enderror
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

@endsection