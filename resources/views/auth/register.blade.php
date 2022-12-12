@extends('layouts.master')

@section('content')
<!-- START: PAGE TITLE -->
<div class="row page-title">
    <div class="container clear-padding text-center flight-title">
        <h3>Register</h3>
        <h4 class="thank">Create your new account</h4>
    </div>
</div>
<!-- END: PAGE TITLE -->

<!-- START: LOGIN/REGISTER -->
<div class="row login-row">
    <div class="container ">
            <div class="col-sm-2 useful-links">
               {{--  <h4>Useful Links</h4>
                <a href="{{ url('terms-conditions') }}">Terms Of Use</a>
                <a href="{{ url('privacy') }}">Privacy Policy</a>
                <a href="{{ url('about') }}">About Us</a> --}}
            </div>
            <div class="col-sm-8 sign-up-form mrg-top-0">
                <div class="col-md-12"><h4>Sign Up</h4></div>
                
{{--                 @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif --}}

                    <form action="{{ route('register') }}" method="POST">
                        @csrf
                        <div class="col-md-6">
                            <label>First name</label>
                            <div class="input-group">
                                <input name="first_name" type="text" value="{{old('first_name')}}" class="form-control" placeholder="First name" required>
                                <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label>Last name</label>
                            <div class="input-group">
                                <input name="last_name" type="text" value="{{old('last_name')}}" class="form-control" placeholder="Last name" required>
                                <span class="input-group-addon"><i class="fa fa-user fa-fw"></i></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label>Email</label>
                            <div class="input-group">
                                <input name="email" type="email" value="{{old('email')}}" class="form-control" placeholder="Email address" required>
                                <span class="input-group-addon"><i class="fa fa-envelope-o fa-fw"></i></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label>Phone</label>
                            <div class="input-group">
                                <input name="phone" type="text" value="{{old('phone')}}" class="form-control" placeholder="Phone Number" required>
                                <span class="input-group-addon"><i class="fa fa-phone fa-fw"></i></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label>Password</label>
                            <div class="input-group">
                                <input name="password" type="password" class="form-control password_field" placeholder="Password" required>
                                <span class="input-group-addon password_show"><i class="fa fa-eye fa-fw"></i></span>
                            </div> 
                        </div>
                        <div class="col-md-6"> 
                            <label>Confirm Password</label>
                            <div class="input-group">
                                <input name="password_confirmation" type="password" class="form-control password_field" placeholder="Retype Password">
                                <span class="input-group-addon password_show"><i class="fa fa-eye fa-fw"></i></span>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label>Address</label>
                            <div class="input-group">
                                <input name="address" type="text" value="{{ old('address') }}" class="form-control" placeholder="Address">
                                <span class="input-group-addon"><i class="fa fa-home"></i></span>
                            </div>  
                        </div>
                        <div class="col-md-6">
                            <label>City</label>
                            <div class="input-group">
                                <input name="city" type="text" value="{{ old('city') }}" class="form-control" placeholder="City">
                                <span class="input-group-addon"><i class="fa fa-home"></i></span>
                            </div>  
                        </div>

                        <div class="col-md-6">
                            <label>State</label>
                            <div class="input-group">
                                <input name="state" type="text" value="{{ old('state') }}" min="0" class="form-control" placeholder="State">
                                <span class="input-group-addon"><i class="fa fa-home"></i></span>
                            </div>  
                        </div>
                        <div class="col-md-6">
                            <label>Zip code</label>
                            <div class="input-group">
                                <input name="zip_code" type="text" value="{{ old('zip_code') }}" class="form-control" placeholder="Zip code">
                                <span class="input-group-addon"><i class="fa fa-home"></i></span>
                            </div>  
                        </div>
                        <div class="col-md-6">
                            <label>Country</label>
                            <div class="input-group">
                                <select name="country" class="form-control">
                                    <option value="USA">USA</option>
                                    <option value="CAN">CAN</option>
                                </select>
                                <span class="input-group-addon"><i class="fa fa-flag"></i></span>
                            </div>  
                        </div>
                        <div class="col-md-12">
                            <input name="agree" {{ old('agree') == 'on' ? 'checked' : '' }} type="checkbox"> I agree To Terms & Conditions
                            <button id="register" class="mrg-top-10" type="submit">REGISTER ME <i class="fa fa-edit"></i></button>
                        </div>
                    </form>
            </div>
        </div>
        <!-- END: LOGIN/REGISTER -->
</div>

@push('script')
<script>
    $('.password_show').click(function(){
        if($('input[type=password]').attr('type')=="password"){
            $('input[type=password]').attr('type', 'text');
        }else{
            $('.password_field').attr('type', 'password');
        }
    });

    $('#register').click(function(){
        $("#register").css("opacity", "0.7");
        $('#register').text('Processing...');
    });
</script>

<!-- Event snippet for Inscrição_Cadastro no Site conversion page -->
<script>
gtag('event', 'conversion', {'send_to': 'AW-11012097706/yKtkCL-x8oQYEKqN_YIp'});
</script>
@endpush

{{-- <div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Register') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="form-group row">
                            <label for="name" class="col-md-4 col-form-label text-md-right">{{ __('Name') }}</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-right">
                            {{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Register') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> --}}
@endsection
