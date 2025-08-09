<!--BEGIN: NAV SECTION -->
<section>
   {{-- <div class="row transparent-menu-top">
      <div class="container clear-padding">
         <div class="navbar-contact">
            <div class="col-md-7 col-sm-6 clear-padding">
               <a href="tel:+13059225334" class="transition-effect"><i class="fa fa-phone"></i> +13059225334</a>
               <a href="mailto:Park@kingparking.us" class="transition-effect"><i class="fa fa-envelope-o"></i> Park@kingparking.us</a>
            </div>
            <div class="col-md-5 col-sm-6 clear-padding search-box">
               <div class="col-md-6 col-xs-5 clear-padding">
                   <form>
                     <div class="input-group">
                        <input type="text" name="search" class="form-control" required placeholder="Search">
                        <span class="input-group-addon"><i class="fa fa-search fa-fw"></i></span>
                     </div> 
                  </form>
               </div>
               <div class="col-md-6 col-xs-7 clear-padding user-logged">
                  @if(Auth::check())
                  <a href="{{ url('profile') }}" class="transition-effect">
                     Hi, {{ Auth::user()->first_name.' '.Auth::user()->last_name }}
                  </a>
                  <a class="transition-effect" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                     <i class="fa fa-sign-out"></i>Log Out
                  </a>
                  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                  @else
                  <a href="{{ route('login') }}" class="transition-effect">
                     Login
                  </a>
                  <a href="{{ route('register') }}" class="transition-effect">
                     <i class="fa fa-sign-in"></i>Register
                  </a>
                  @endif
               </div>
            </div>
         </div>
      </div>
   </div>
<div class="clearfix"></div> --}}


   <div class="row transparent-menu">
      <div class="container clear-padding">
         <!-- BEGIN: HEADER -->
         <div class="navbar-wrapper">
            <div class="navbar navbar-default" role="navigation">
               <!-- BEGIN: NAV-CONTAINER -->
               <div class="nav-container">
                  <div class="navbar-header">
                     <!-- BEGIN: TOGGLE BUTTON (RESPONSIVE)-->
                     <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                     </button>
                     
                     <!-- BEGIN: LOGO -->
                     <a class="navbar-brand logo padd-0" href="{{ url('/') }}">
                        <img class="pull-left" src="{{ asset('assets/images/logo/site_logo2.png') }}" width="90">
                        <span class="comp-name"><b>King Parking</b></span>
                     </a>
                  </div>
                  
                  <!-- BEGIN: NAVIGATION -->
                  <div class="navbar-collapse collapse">
                     <ul class="nav navbar-nav navbar-right">
                        <li class="dropdown">
                           <a class="dropdown-toggle" href="{{ url('/') }}"><i class="fa fa-home"></i> HOME </a>
                        </li>

                        <li class="dropdown">
                           <a href="tel:+13059225334"><i class="fa fa-phone"></i>+1 305 922 5334</a>
                        </li>

                        <li class="dropdown">
                           <a href="https://wa.me/13059225334"><i class="fa fa-whatsapp"></i>+1 305 922 5334</a>
                        </li>

                        {{-- <li class="dropdown">
                           <a onclick="activeTab('flight');" class="dropdown-toggle" href="#flight" aria-controls="flight" role="tab" data-toggle="tab"><i class="fa fa-map-marker"></i> PARKINGS </a>
                        </li>

                        <li class="dropdown mega">
                           <a class="dropdown-toggle" href="{{ url('/') }}"><i class="fa fa-bed"></i> HOTELS </a>
                           <div class="clearfix"></div>
                        </li>
                        <li class="dropdown mega">
                           <a class="dropdown-toggle" href="#"><i class="fa fa-plane"></i> FLIGHTS </a>
                           <div class="clearfix"></div>
                        </li>
                        <li class="dropdown mega">
                           <a class="dropdown-toggle" href="#"><i class="fa fa-taxi"></i> CARS </a>
                           <div class="clearfix"></div>
                        </li>

                        <li class="dropdown mega">
                           <a onclick="activeTab('cruise');" class="dropdown-toggle" href="#cruise" aria-controls="cruise" role="tab" data-toggle="tab"><i class="fa fa-ship"></i> CRUISE </a>
                           <div class="clearfix"></div>
                        </li>

                        @if(Session::has('reservation') && !empty(Session::get('reservation')['type_id']))
                        <li class="dropdown mega">
                           <a class="dropdown-toggle" href="{{ url('reservation/summary') }}"><i class="fa fa-calendar"></i> Booking <span class="label label-danger">1</span></a>
                           <div class="clearfix"></div>
                        </li>
                        @endif --}}

                        <li class="dropdown">
                           <a class="dropdown-toggle" href="#" data-toggle="dropdown"><i class="fa fa-user"></i> Account <i class="fa fa-caret-down"></i></a>
                        <ul class="dropdown-menu">
                        @if(Auth::check())
                        <li><a href="{{ url('profile') }}" class="transition-effect">
                           Hi, {{ Auth::user()->first_name.' '.Auth::user()->last_name }}
                        </a></li>
                        <li>
                        <a class="transition-effect" href="{{ route('logout') }}"
                                             onclick="event.preventDefault();
                                                           document.getElementById('logout-form').submit();">
                           <i class="fa fa-sign-out"></i>Log Out
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                           @csrf 
                        </form>
                        </li>
                        @else
                           <li><a href="{{ route('login') }}"><i class="fa fa-sign-in"></i>&nbsp;&nbsp;Login</a></li>
                           <li><a href="{{ route('register') }}"><i class="fa fa-user-plus"></i>&nbsp;&nbsp;Register</a></li>
                           <li><a href="{{ route('otp.login') }}"><i class="fa fa-user"></i>&nbsp;&nbsp;Guest Login</a></li>
                           <li><a href="{{ route('direct.update') }}"><i class="fa fa-exchange"></i>&nbsp;&nbsp;Extension</a></li>
                           <li><a href="{{ route('direct.update') }}"><i class="fa fa-exchange"></i>&nbsp;&nbsp;Cancellation</a></li>
                        @endif
                        </ul>
                        </li>
                     </ul>
                  </div>
                  <!-- END: NAVIGATION -->
               </div>
               <!--END: NAV-CONTAINER -->
            </div>
         </div>
         <!-- END: HEADER -->
      </div>
   </div>
</section>
<!-- END: NAV SECTION -->