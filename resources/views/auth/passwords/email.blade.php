@extends('layouts.master')

@section('content')

<!-- START: PAGE TITLE -->
<div class="row page-title">
    <div class="container clear-padding text-center flight-title">
        <h3>RESET PASSWORD</h3>
        <h4 class="thank">Enter your email to reset password</h4>
    </div>
</div>
<!-- END: PAGE TITLE -->

<!-- START: LOGIN/REGISTER -->
<div class="row login-row">
    <div class="container">
        <div class="col-sm-7 sign-up-form mrg-top-0">
            <div class="login-form mrg-top-0">
                <div class="col-md-12">
                    <h4>Reset Password</h4>
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('password.email') }}" id="reset-form">
                        @csrf
                        <label>Email</label>
                        <div class="input-group">
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="Email address" required autocomplete="email" autofocus>
                            <span class="input-group-addon"><i class="fa fa-envelope-o fa-fw"></i></span>
                        </div>

                        <input 
                            type="text" 
                            name="extra_field" 
                            id="extra_field" 
                            autocomplete="off" 
                            style="display: none;" 
                        />

                        <button class="mrg-top-10" type="submit">SEND RESET LINK <i class="fa fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- END: LOGIN/REGISTER -->

@endsection
