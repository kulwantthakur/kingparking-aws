<!-- Modal -->
<div class="modal fade" id="dateModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content" style="max-width: 510px;">
            <div class="modal-header">
                <button type="button" onclick="closeModal('dateModal');" aria-label="Close" class="close"><span aria-hidden="true">×</span></button>
                <h5 class="modal-title">Select dates/times to continue</h5>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="from_date">Check-in Date/Time</label>
                    <div class="date-time-group">
                        <input type="text" required name="modal_check_in_date" id="modal_check_in_date" autocomplete="off" value="{{ Helpers::formatDate(Request::query('check_in_date')) }}" class="form-control date hasDatepicker check_in_date" placeholder="DD/MM/YYYY">
{{--                        <div class="time">--}}
{{--                            <select id="from_time" class="form-control">--}}
{{--                                @include('dropdown.time')--}}
{{--                            </select>--}}
{{--                        </div>--}}
                    </div>
                    <div class="red text-danger" id="check_in_msg"></div>
                    <!---->
                    <!---->
                </div>
                <div class="form-group">
                    <label for="from_time">Check-in Date/Time</label>
                    <div class="date-time-group">
                        <input type="text" required name="modal_check_in_time" id="modal_check_in_time" autocomplete="off" value="{{ Request::query('check_in_time') }}" class="form-control date hasDatepicker check_in_time" placeholder="DD/MM/YYYY">
{{--                        <div class="time">--}}
{{--                            <select id="from_time" class="form-control">--}}
{{--                                @include('dropdown.time')--}}
{{--                            </select>--}}
{{--                        </div>--}}
                    </div>
                    <div class="red text-danger" id="check_in_msg"></div>
                    <!---->
                    <!---->
                </div>
                <div class="form-group">
                    <label for="to_date">Check-out Date/Time</label>
                    <div class="date-time-group">
                        <input type="text" required name="modal_check_out_date" id="modal_check_out_date" autocomplete="off" value="{{ Helpers::formatDate(Request::query('check_out_date')) }}" class="form-control date hasDatepicker check_out_date" placeholder="DD/MM/YYYY">
{{--                        <div class="time">--}}
{{--                            <select id="to_time" class="form-control">--}}
{{--                                @include('dropdown.time')--}}
{{--                            </select>--}}
{{--                        </div>--}}
                    </div>
                    <div class="red text-danger" id="check_out_msg"></div>
                </div>
                <div class="form-group">
                    <label for="to_date">Check-out Date/Time</label>
                    <div class="date-time-group">
                        <input type="text" required name="modal_check_out_time" id="modal_check_out_time" autocomplete="off" value="{{ Request::query('check_out_time') }}" class="form-control date hasDatepicker check_out_time" placeholder="DD/MM/YYYY">
{{--                        <div class="time">--}}
{{--                            <select id="to_time" class="form-control">--}}
{{--                                @include('dropdown.time')--}}
{{--                            </select>--}}
{{--                        </div>--}}
                    </div>
                    <div class="red text-danger" id="check_out_msg"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn search-button btn transition-effect mrg-top-0" id="continue">Continue </button>
                <button class="btn btn-light" onclick="closeModal('dateModal');">Close</button>
            </div>
        </div>
    </div>
</div>
