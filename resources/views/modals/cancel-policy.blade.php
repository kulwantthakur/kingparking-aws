<!--cancel policy modal-->
<div class="modal fade" id="cancelPolicy" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" onclick="closeModal('cancelPolicy');" aria-label="Close" class="close"><span aria-hidden="true">×</span></button>
                <h3 class="tab-heading" id="reviews">Cancellation Policy</h3>
            </div>
            <div class="modal-body" >
                <div id="review-modal-body" class="guest-review">
                    <p style="line-height: 1.8; margin-top: 0px; font-size: 15px;">
                    We understand that plans can change and sometimes you may need to cancel your parking reservation. That's why we offer a hassle-free cancellation policy. 

                    If you need to cancel your reservation, you can do so on our website. As long as you cancel any time before the start date and time of your reservation, you will receive a full refund. Please note that we cannot accept any cancellation requests after the scheduled arrival date and time. 

                    To ensure a smooth cancellation process, please remember to cancel in advance. It's important to note that all cancellation requests must be made through <a href="{{ url('') }}">KingParking.us</a>, and not directly with the parking facility. 

                    Please remember that unused parking reservations will not be refunded. Make sure to use your reservation to avoid any disappointment. 
                    <br>
                    If you need to cancel your reservation, simply click on the "<b>cancel your reservation</b>" link provided in your email confirmation of your parking reservation. Once you cancel, you will receive an email confirmation of your cancellation. 

                    We aim to provide the best customer service possible, and our cancellation policy is designed to make your experience with us as seamless as possible. If you have any further questions or concerns, please don't hesitate to reach out to our team.
                    </p>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-light" onclick="closeModal('cancelPolicy');">Close</button>
            </div>
        </div>
    </div>
</div>
<!--review modal end-->