<!--START : FOOTER-->
<section id="footer">
   <footer>
      <div class="row main-footer-sub">
         {{-- <div class="container clear-padding">
            <div class="col-md-7 col-sm-7">
               <form >
                  <label>SUBSCRIBE TO OUR NEWSLETTER</label>
                  <div class="clearfix"></div>
                  <div class="col-md-9 col-sm-8 col-xs-6 clear-padding">
                     <input class="form-control" type="email" required placeholder="Enter Your Email" name="email">
                  </div>
                  <div class="col-md-3 col-sm-4 col-xs-6 clear-padding">
                     <button type="submit"><i class="fa fa-paper-plane"></i>SUBSCRIBE</button>
                  </div>
               </form>
            </div>
            <div class="col-md-5 col-sm-5">
               <div class="social-media pull-right">
                  <ul>
                     <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                     <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                     <li><a href="#"><i class="fa fa-instagram"></i></a></li>
                     <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                     <li><a href="#"><i class="fa fa-youtube"></i></a></li>
                  </ul>
               </div>
            </div>
         </div>
      </div> --}}
      <div class="main-footer row">
         <div class="container clear-padding">
            <div class="text-center col-md-4 col-sm-6 about-box">
               <h3>Support</h3>
               <p>KingParking.us customer service team is available through email, chat, or phone to assist you anytime. Feel free to contact us at anytime.</p>
               {{-- <a href="#">READ MORE</a> --}}
            </div>
{{--             <div class="col-md-3 col-sm-6 links">
               <h4>Popular Locations</h4>
               <ul>
                  <li><a href="#">Miami</a></li>
                  <li><a href="#">Florida</a></li>
                  <li><a href="#">New York</a></li>
                  <li><a href="#">Washington</a></li>
                  <li><a href="#">Florence</a></li>
               </ul>
            </div> 
            <div class="clearfix visible-sm-block"></div>--}}
            <div class="text-center col-md-4 col-sm-6 links">
               <h4>Our Services</h4>
               <ul>
                  {{-- <li><a onclick="activeTab('flight');" class="dropdown-toggle" href="#flight" aria-controls="flight" role="tab" data-toggle="tab">Airport Parking</a></li>
                  <li><a onclick="activeTab('cruise');" class="dropdown-toggle" href="#cruise" aria-controls="cruise" role="tab" data-toggle="tab">Cruise Parking</a></li> --}}

                  <li>Airport Parking</li>
                  <li>Cruise Parking</li>
                  
               </ul>
            </div>
            <div class="text-center col-md-4 col-sm-6 contact-box">
               <h4>Contact Us</h4>
               {{-- <p><i class="fa fa-home"></i> Fort Lauderdale, FL, USA</p> --}}
               <p><i class="fa fa-phone"></i> <a href="tel:+13059225334">+13059225334</a></p>
               <p><i class="fa fa-envelope-o"></i> <a href="mailto:Park@kingparking.us">Park@kingparking.us</a></p>
            </div>
            <div class="clearfix"></div>
            <div class="col-md-6 text-center we-accept">
               <h4>We Accept</h4>
               <ul>
                  <li><img src="{{ asset('assets/images/card/mastercard.png') }}" alt="card"></li>
                  <li><img src="{{ asset('assets/images/card/american-express.png') }}" alt="card"></li>
                  <li><img src="{{ asset('assets/images/card/visa.png') }}" alt="card"></li>
                  <li><img src="{{ asset('assets/images/card/mastercard.png') }}" alt="card"></li>
               </ul>
            </div>
            <div class="col-md-6">
               <div class="social-media pull-right">
                  <ul>
                     <li><a href="https://www.facebook.com/kingparkingus"><i class="fa fa-facebook"></i></a></li>
                     <li><a href="https://www.instagram.com/kingparkingus"><i class="fa fa-instagram"></i></a></li>
                     <li><a href="https://www.tiktok.com/@kingparkingus"><i class="font-bold">T</i></a></li>
                     <li><a href=" https://www.youtube.com/@kingparkingus"><i class="fa fa-youtube"></i></a></li>
                  </ul>
               </div>
            </div>
            <!-- (c) 2005, 2023. Authorize.Net is a registered trademark of CyberSource Corporation --> 
            <div class="AuthorizeNetSeal" style="margin: 0 auto;"> 
               <script type="text/javascript" language="javascript">var ANS_customer_id="9d3dd589-8a2f-4946-8518-5aa7f9fad10c";</script> 
               <script type="text/javascript" language="javascript" src="//verify.authorize.net:443/anetseal/seal.js" ></script> 
            </div>

         </div>
      </div>
      <div class="main-footer-nav row">
         <div class="container clear-padding">
            <div class="col-md-6 col-sm-6">
               <p>Copyright &copy; {{ date('Y') }} KingParking. All Rights Reserved.</p>
            </div>
            <div class="col-md-6 col-sm-6">
               <ul>
                  <li><a href="{{ url('about') }}">About Us</a></li>
                  <li><a href="{{ url('terms-conditions') }}">Terms & Conditions</a></li>
                  <li><a href="{{ url('privacy') }}">Privacy Policy</a></li>
               </ul>
            </div>
            <div class="go-up">
               <a href="#"><i class="fa fa-arrow-up"></i></a>
            </div>
         </div>
      </div>
   </footer>
</section>
@push('script')
<!-- Event snippet for Page view conversion page -->
<script>
  gtag('event', 'conversion', {'send_to': 'AW-10845400454/jdHQCLumxbADEIbbvrMo'});
</script>
@endpush
<!-- END: FOOTER