@extends('layouts.master')

@section('content')


<!-- START: PAGE TITLE -->
<div class="row page-title">
    <div class="container clear-padding text-center flight-title">
        <h3>GUEST LOGIN</h3>
        <h4 class="thank">Update/Cancel the reservation</h4>
    </div>
</div>
<!-- END: PAGE TITLE -->

<!-- START: LOGIN/REGISTER -->
<div class="row login-row">
    <div class="container ">
            <div class="col-sm-7 sign-up-form mrg-top-0">
                <div class="login-form mrg-top-0">
                    <div class="col-md-12">
                    @if (session('error'))
                        <p class="text-danger">{{ session('error') }}</p>
                    @endif
                    @if (session('success'))
                        <p class="text-success">{{ session('success') }}</p>
                    @endif
                    <h4>Login</h4>
                    <form method="POST" action="{{ route('otp.send') }}">
                        @csrf
                        <label>Email</label>
                        <div class="input-group">
                            <input name="email" type="email" class="form-control" placeholder="Email address" required>
                            <span class="input-group-addon"><i class="fa fa-envelope-o fa-fw"></i></span>
                        </div>
                        <button class="mrg-top-10" type="submit">Send OTP <i class="fa fa-sign-in"></i></button>
                    </form>

                    <form method="POST" action="{{ route('otp.verify') }}" class="mrg-top-10">
                        @csrf
                        <label>Enter OTP</label>
                        <input type="hidden" name="email" value="{{ session('email') }}">
                        <div class="input-group">
                            <input name="otp" type="text" class="form-control" placeholder="Enter OTP" required>
                        </div>
                        <button class="mrg-top-10" type="submit">Verify OTP<i class="fa fa-sign-in"></i></button>
                    </form>
                </div>
            </div>
        </div>
        <!-- END: LOGIN/REGISTER -->
</div>

@push('script')
<script>
    // $('.password_show').click(function(){
    //     if($('input[type=password]').attr('type')=="password"){
    //         $('input[type=password]').attr('type', 'text');
    //     }else{
    //         $('.password_field').attr('type', 'password');
    //     }
    // });
</script>
@endpush

@endsection
