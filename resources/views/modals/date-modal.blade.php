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
                        <input style="border-radius: 0px !important;" type="text" required name="modal_check_in" id="modal_check_in" autocomplete="off" value="{{ Request::query('check_in') }}" class="form-control date hasDatepicker check_in" placeholder="DD/MM/YYYY">
                        <div class="time">
                            <select id="from_time" class="form-control">
                                <option value=""> -- Select Time -- </option>
                                <option value="01:00"> 01:00 am </option>
                                <option value="01:30"> 01:30 am </option>
                                <option value="02:00"> 02:00 am </option>
                                <option value="02:30"> 02:30 am </option>
                                <option value="03:00"> 03:00 am </option>
                                <option value="03:30"> 03:30 am </option>
                                <option value="04:00"> 04:00 am </option>
                                <option value="04:30"> 04:30 am </option>
                                <option value="05:00"> 05:00 am </option>
                                <option value="05:30"> 05:30 am </option>
                                <option value="06:00"> 06:00 am </option>
                                <option value="06:30"> 06:30 am </option>
                                <option value="07:00"> 07:00 am </option>
                                <option value="07:30"> 07:30 am </option>
                                <option value="08:00"> 08:00 am </option>
                                <option value="08:30"> 08:30 am </option>
                                <option value="09:00"> 09:00 am </option>
                                <option value="09:30"> 09:30 am </option>
                                <option value="10:00"> 10:00 am </option>
                                <option value="10:30"> 10:30 am </option>
                                <option value="11:00"> 11:00 am </option>
                                <option value="11:30"> 11:30 am </option>
                                <option value="12:00"> 12:00 pm </option>
                                <option value="12:30"> 12:30 pm </option>
                                <option value="13:00"> 01:00 pm </option>
                                <option value="13:30"> 01:30 pm </option>
                                <option value="14:00"> 02:00 pm </option>
                                <option value="14:30"> 02:30 pm </option>
                                <option value="15:00"> 03:00 pm </option>
                                <option value="15:30"> 03:30 pm </option>
                                <option value="16:00"> 04:00 pm </option>
                                <option value="16:30"> 04:30 pm </option>
                                <option value="17:00"> 05:00 pm </option>
                                <option value="17:30"> 05:30 pm </option>
                                <option value="18:00"> 06:00 pm </option>
                                <option value="18:30"> 06:30 pm </option>
                                <option value="19:00"> 07:00 pm </option>
                                <option value="19:30"> 07:30 pm </option>
                                <option value="20:00"> 08:00 pm </option>
                                <option value="20:30"> 08:30 pm </option>
                                <option value="21:00"> 09:00 pm </option>
                                <option value="21:30"> 09:30 pm </option>
                                <option value="22:00"> 10:00 pm </option>
                                <option value="22:30"> 10:30 pm </option>
                                <option value="23:00"> 11:00 pm </option>
                                <option value="23:30"> 11:30 pm </option>
                                <option value="00:00"> 12:00 am </option>
                                <option value="00:30"> 12:30 am </option>
                            </select>
                        </div>
                    </div>
                    <div class="red text-danger" id="check_in_msg"></div>
                    <!---->
                    <!---->
                </div>
                <div class="form-group">
                    <label for="to_date">Check-out Date/Time</label>
                    <div class="date-time-group">
                        <input style="border-radius: 0px !important;" type="text" required name="modal_check_out" id="modal_check_out" autocomplete="off" value="{{ Request::query('check_out') }}" class="form-control date hasDatepicker check_out" placeholder="DD/MM/YYYY">
                        <div class="time">
                            <select id="to_time" class="form-control">
                                <option value=""> -- Select Time -- </option>
                                <option value="01:00"> 01:00 am </option>
                                <option value="01:30"> 01:30 am </option>
                                <option value="02:00"> 02:00 am </option>
                                <option value="02:30"> 02:30 am </option>
                                <option value="03:00"> 03:00 am </option>
                                <option value="03:30"> 03:30 am </option>
                                <option value="04:00"> 04:00 am </option>
                                <option value="04:30"> 04:30 am </option>
                                <option value="05:00"> 05:00 am </option>
                                <option value="05:30"> 05:30 am </option>
                                <option value="06:00"> 06:00 am </option>
                                <option value="06:30"> 06:30 am </option>
                                <option value="07:00"> 07:00 am </option>
                                <option value="07:30"> 07:30 am </option>
                                <option value="08:00"> 08:00 am </option>
                                <option value="08:30"> 08:30 am </option>
                                <option value="09:00"> 09:00 am </option>
                                <option value="09:30"> 09:30 am </option>
                                <option value="10:00"> 10:00 am </option>
                                <option value="10:30"> 10:30 am </option>
                                <option value="11:00"> 11:00 am </option>
                                <option value="11:30"> 11:30 am </option>
                                <option value="12:00"> 12:00 pm </option>
                                <option value="12:30"> 12:30 pm </option>
                                <option value="13:00"> 01:00 pm </option>
                                <option value="13:30"> 01:30 pm </option>
                                <option value="14:00"> 02:00 pm </option>
                                <option value="14:30"> 02:30 pm </option>
                                <option value="15:00"> 03:00 pm </option>
                                <option value="15:30"> 03:30 pm </option>
                                <option value="16:00"> 04:00 pm </option>
                                <option value="16:30"> 04:30 pm </option>
                                <option value="17:00"> 05:00 pm </option>
                                <option value="17:30"> 05:30 pm </option>
                                <option value="18:00"> 06:00 pm </option>
                                <option value="18:30"> 06:30 pm </option>
                                <option value="19:00"> 07:00 pm </option>
                                <option value="19:30"> 07:30 pm </option>
                                <option value="20:00"> 08:00 pm </option>
                                <option value="20:30"> 08:30 pm </option>
                                <option value="21:00"> 09:00 pm </option>
                                <option value="21:30"> 09:30 pm </option>
                                <option value="22:00"> 10:00 pm </option>
                                <option value="22:30"> 10:30 pm </option>
                                <option value="23:00"> 11:00 pm </option>
                                <option value="23:30"> 11:30 pm </option>
                                <option value="00:00"> 12:00 am </option>
                                <option value="00:30"> 12:30 am </option>
                            </select>
                        </div>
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
