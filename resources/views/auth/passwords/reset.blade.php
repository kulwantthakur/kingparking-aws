@extends('layouts.master')

@section('content')

<!-- START: PAGE TITLE -->
<div class="row page-title">
    <div class="container clear-padding text-center flight-title">
        <h3>RESET PASSWORD</h3>
        <h4 class="thank">Enter your new password</h4>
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
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        <label>Email</label>
                        <div class="input-group">
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" placeholder="Email address" required autocomplete="email" autofocus>
                            <span class="input-group-addon"><i class="fa fa-envelope-o fa-fw"></i></span>
                        </div>
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror

                        <label>New Password</label>
                        <div class="input-group">
                            <input id="password" type="password" class="form-control password_field @error('password') is-invalid @enderror" name="password" placeholder="New password" required autocomplete="new-password">
                            <span class="input-group-addon password_show"><i class="fa fa-eye fa-fw"></i></span>
                        </div>
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror

                        <label>Confirm Password</label>
                        <div class="input-group">
                            <input id="password-confirm" type="password" class="form-control password_field" name="password_confirmation" placeholder="Confirm password" required autocomplete="new-password">
                            <span class="input-group-addon password_show"><i class="fa fa-eye fa-fw"></i></span>
                        </div>

                        <button class="mrg-top-10" type="submit">RESET PASSWORD <i class="fa fa-key"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- END: LOGIN/REGISTER -->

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

@endsection
