@extends('layouts.master')

@section('content')


<!-- START: PAGE TITLE -->
<div class="row page-title">
    <div class="container clear-padding text-center flight-title">
        <h3>LOGIN</h3>
        <h4 class="thank">Login to your account</h4>
    </div>
</div>
<!-- END: PAGE TITLE -->

<!-- START: LOGIN/REGISTER -->
<div class="row login-row">
    <div class="container ">
            {{-- <div class="col-sm-2 useful-links">
                <h4>Useful Links</h4>
                <a href="{{ url('terms-conditions') }}">Terms Of Use</a>
                <a href="{{ url('privacy') }}">Privacy Policy</a>
                <a href="{{ url('about') }}">About Us</a>
            </div> --}}
            <div class="col-sm-7 sign-up-form mrg-top-0">
                <div class="login-form mrg-top-0">
                    <div class="col-md-12">
                    <h4>Login</h4>
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <label>Email</label>
                        <div class="input-group">
                            <input name="email" type="email" class="form-control" placeholder="Email address" required>
                            <span class="input-group-addon"><i class="fa fa-envelope-o fa-fw"></i></span>
                        </div>
                        <label>Password</label>
                        <div class="input-group">
                            <input name="password" type="password" class="form-control password_field" placeholder="Password" required>
                            <span class="input-group-addon password_show"><i class="fa fa-eye fa-fw"></i></span>
                        </div>                  
                        <label><input type="checkbox" name="remember"> Remember me</label>

                        @if (Route::has('password.request'))
                            <a class="btn btn-link pull-right" href="{{ route('password.request') }}">
                                {{ __('Forgot Your Password?') }}
                            </a>
                        @endif

                        <button class="mrg-top-10" type="submit">LOGIN <i class="fa fa-sign-in"></i></button>

                    </form>
                    </div>
                </div>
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
</script>
@endpush

{{-- <div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Login') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="form-group row">
                            <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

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
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Login') }}
                                </button>

                                @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> --}}
@endsection
