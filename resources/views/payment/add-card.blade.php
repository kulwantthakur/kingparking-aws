<div class="add-new-card">
    <div class="col-md-12"><h4><b>Add Card</b></h4></div>
    <div class="col-md-6 ol-sm-6">
        <label>Card Number</label>
        <input type="text" placeholder="xxxxxxxxxxxxxxxx" value="{{ old('card_number') }}" id="card_number" name="card_number" required class="form-control">
    </div>
    <div class="col-md-6 ol-sm-6">
        <label>CVC Number</label>
        <input type="text" id="cvc" required placeholder="xxx" value="{{ old('cvc') }}" name="cvc" class="form-control">
    </div>
    <div class="col-md-6 ol-sm-6">
        <label>Card Expiry Month</label>
        <select class="form-control" name="expiry_month">
            @foreach(Helpers::getNumber(1,12) as $opt)
            <option value="{{ $opt }}">{{ $opt }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6 ol-sm-6">
        <label>Card Expiry Year</label>
        <select class="form-control" name="expiry_year">
            @foreach(Helpers::getNumber(date('y'), date('y')+8) as $opt)
            <option value="{{ $opt }}">{{ '20'.$opt }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6 ol-sm-6">
        <label>Do you have coupon code?</label>
        <input type="text" id="coupon" placeholder="Enter valid coupon code here" value="{{ old('coupon') }}" name="coupon" class="form-control">
        <a href="javascript:void(0)" id="btn-coupon" class="btn btn-sm btn-success" style="max-width: 100px;" max="10" onclick="verifyCoupon()">Verify Coupon</a>
        <div id="coupon_msg"></div>
    </div>
    {{-- <div class="col-md-12">
        <label><input type="checkbox" name="alert"> Save this card for future</label>
    </div> --}}
    <div class="col-md-12">
        @if($sold_out==1)
        <button id="sold_out" disabled="true" style="opacity: 0.6;">SOLD OUT</button>
        @else
        <input required name="agree" {{ old('agree') == 'on' ? 'checked' : '' }} type="checkbox">
        <label for="agree">I agree to reservation <a class="text-blue" href="#" onclick="openModal('cancelPolicy')">cancellation policy</a></label>
        {{-- <div class="g-recaptcha" data-sitekey="6LdMTiwpAAAAADBSLZ3MGk3iMD5ugX3kQyR3knp7"></div>
        <div class="re-captcha text-danger">Please Verify the reCaptcha and then click "Confirm Booking"</div> --}}
        <input type="hidden" value="" name="ozi_code">
        <button id="confirm_booking" type="submit">CONFIRM BOOKING <i class="fa fa-chevron-right"></i></button>
        <p id="confirm_text"></p>
        @endif
    </div>
</div>

@include('modals.cancel-policy')