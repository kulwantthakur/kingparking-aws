@extends('layouts.master')

@section('content')


<!-- START: PAGE TITLE -->
<div class="row page-title">
    <div class="container clear-padding text-center flight-title">
        <h3>Update/Cancel the reservation</h3>
    </div>
</div>
<!-- END: PAGE TITLE -->

<!-- START: LOGIN/REGISTER -->
<div class="container ">
    <div class="row login-row">
        <div class="col-sm-12 sign-up-form mrg-top-0">
            <div class="login-form mrg-top-0">
                @if (session('error'))
                    <p class="text-danger">{{ session('error') }}</p>
                @endif
                @if (session('success'))
                    <p class="text-success">{{ session('success') }}</p>
                @endif
                <h4>Login</h4>
                <div class="row">
                    <div class="col-sm-6">
                        <form method="POST" action="{{ route('otp.send') }}">
                            @csrf
                            <label>Ticket No</label>
                            <div class="input-group">
                                <input name="ticket_no" type="text" value="{{ old('ticket_no', session('ticket_no')) }}" class="form-control" placeholder="Ticket No" >
                                <span class="input-group-addon"><i class="fa fa-ticket fa-fw"></i></span>
                            </div>
                            <label>Email</label>
                            <div class="input-group">
                                <input name="email" type="email" value="{{ old('email', session('email')) }}" class="form-control" placeholder="Email address" >
                                <span class="input-group-addon"><i class="fa fa-envelope-o fa-fw"></i></span>
                            </div>
                            <button class="mrg-top-10" type="submit">Send OTP <i class="fa fa-sign-in"></i></button>
                        </form>
                    </div>
                    <div class="col-sm-6">
                        <form method="POST" action="{{ route('otp.verify') }}">
                            @csrf
                            <label>Enter OTP</label>
                            <input type="hidden" name="email" value="{{ session('email') }}">
                            @if(session('ticket_no'))
                                <input type="hidden" name="ticket_no" value="{{ session('ticket_no') }}">
                            @endif
                            <div class="input-group">
                                <input name="otp" type="text" class="form-control" placeholder="Enter OTP" required>
                                <span class="input-group-addon"><i class="fa fa-asterisk fa-fw"></i></span>
                            </div>
                            <button class="mrg-top-10" type="submit">Verify OTP<i class="fa fa-sign-in"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- END: LOGIN/REGISTER -->

@endsection
