<form>
    <div class="row">
        {{-- <div class="col-md-3">
            <label class="label-control">Select Airport</label>
            <select name="location_id" class="form-control select2">
                <option value="">All</option>
                @foreach ($airports as $airport)
                <option @if(Request::get('airport_id')==$airport->id) {{ 'selected' }} @endif value="{{ $airport->id }}">{{ $airport->name }}</option>
                @endforeach
            </select>
        </div> --}}
        <div class="col-md-3">
            <label class="label-control">Select Location</label>
            <select name="location_id" class="form-control select2">
                <option value="">All</option>
                @foreach ($locations as $loc)
                <option @if(Request::get('location_id')==$loc->id) {{ 'selected' }} @endif value="{{ $loc->id }}">{{ $loc->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="label-control">Select Month</label>
            <select name="month" class="form-control select2">
                @foreach(\App\Helper\Helpers::getAllMonths() as $key => $month)
                    <option value="{{ $key+1 }}" @if(Request::get('month')==$key+1) {{ 'selected' }} @endif>{{ $month }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="label-control">Check In</label>
            <input type="date" value="{{ Request::get('check_in') }}" placeholder="Check In" name="check_in" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="label-control">Check Out</label>
            <input type="date" value="{{ Request::get('check_out') }}" placeholder="Check Out" name="check_out" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="label-control">Status</label>
            <select name="status" class="form-control select2">
                <option value="">Select Status</option>
                <option @if(Request::get('status')=='confirmed') {{ 'selected' }} @endif value="confirmed">Confirmed</option>
                <option @if(Request::get('status')=='cancelled') {{ 'selected' }} @endif value="cancelled">Cancelled</option>
            </select>
        </div>
        {{--
        <div class="col-md-3">
            <label class="label-control">To</label>
            <input type="date" value="{{ Request::get('to') }}" placeholder="To" name="to" class="form-control">
        </div> --}}
        <div class="col-md-3" style="margin-top: 25px; margin-bottom: 25px;">
            <button class="btn btn-success">Filter</button>
            <a href="{{ url('admin/reservations') }}" class="btn btn-warning">Reset Filter</a>
        </div>
    </div>
</form>