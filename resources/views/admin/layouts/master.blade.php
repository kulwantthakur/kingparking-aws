<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/logo/logo_blue_bg.PNG') }}">
    <title>Admin King Parking</title>

    <!-- Bootstrap Core CSS -->
    <link href="{{ asset('assets/admin/bootstrap/dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Menu CSS -->
    <link href="{{ asset('assets/admin/plugins/bower_components/sidebar-nav/dist/sidebar-nav.min.css') }}" rel="stylesheet">
    <!-- morris CSS -->
    <link href="{{ asset('assets/admin/plugins/bower_components/morrisjs/morris.css') }}" rel="stylesheet">
    <!-- chartist CSS -->
    <link href="{{ asset('assets/admin/plugins/bower_components/chartist-js/dist/chartist.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/plugins/bower_components/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.css') }}" rel="stylesheet">
    <!-- animation CSS -->
    <link href="{{ asset('assets/admin/css/animate.css') }}" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('assets/admin/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/custom.css') }}" rel="stylesheet">
    <!-- color CSS -->
    <link href="{{ asset('assets/admin/css/colors/default.css') }}" id="theme" rel="stylesheet">

    <link href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css" id="theme" rel="stylesheet">

    @yield("style")
</head>

<body class="fix-header">
    <div id="wrapper">
        <nav class="navbar navbar-default navbar-static-top m-b-0">
            <div class="navbar-header">
                <div class="top-left-part">
                    <!-- Logo -->
                    <a class="logo" href="{{ url('admin/dashboard') }}">
                        <span class="hidden-xs">
                            <img src="{{ asset('assets/images/logo/logo_blue.jpeg') }}" height="60px" alt="home" class="light-logo" />
                        </span>
                        <span style="color: #17a2b8;" class="hidden-lg hidden-md hidden-sm">KP</span>
                    </a>
                </div>
                <!-- /Logo -->
                <ul class="nav navbar-top-links navbar-right pull-right">
                    <li>
                        <a class="profile-pic" href="#"> <img src="{{ asset('assets/images/logo/site_logo.webp') }}" alt="user-img" width="36" class="img-circle"><b class="hidden-xs">{{ Auth::user()->first_name.", ".Auth::user()->last_name }}</b></a>
                    </li>
                </ul>
            </div>
        </nav>
        <div class="navbar-default sidebar" role="navigation">
            <div class="sidebar-nav slimscrollsidebar">
                <div class="sidebar-head">
                    <h3><span class="fa-fw open-close"><i class="ti-close ti-menu"></i></span> <span class="hide-menu">Navigation</span></h3>
                </div>
                <ul class="nav" id="side-menu">
                    <li style="padding: 70px 0 0;">
                        <a href="{{ url('admin/dashboard') }}" class="waves-effect"><i class="fa fa-dashboard fa-fw" aria-hidden="true"></i>Dashboard</a>
                    </li>
                    <li>
                        <a href="{{ url('admin/airports') }}" class="waves-effect">
                            <i class="fa fa-plane fa fa-fw" aria-hidden="true"></i>All Airports</a>
                    </li>

                    <li>
                        <a href="{{ url('admin/locations') }}" class="waves-effect"><i class="fa fa-map-marker fa-fw" aria-hidden="true"></i>All Locations</a>
                    </li>
                   <li>
                        <a href="{{ url('admin/reservations') }}" class="waves-effect"><i class="fa fa-table fa-fw" aria-hidden="true"></i>Reservations</a>
                    </li>
                     
                    <li>
                        <a href="{{ url('admin/customers') }}" class="waves-effect"><i class="fa fa-users fa-fw" aria-hidden="true"></i>Mange Customers</a>
                    </li>

                    <li>
                        <a href="{{ url('admin/blogs') }}" class="waves-effect"><i class="fa fa-table fa-fw" aria-hidden="true"></i>Mange Blogs</a>
                    </li>

                        <!-- Reports Dropdown -->
                    <li class="dropdown">
                        <a href="#" class="waves-effect dropdown-toggle" data-toggle="collapse" data-target="#reports-menu">
                            <i class="fa fa-file-text fa-fw" aria-hidden="true"></i>Reports <span class="fa fa-caret-down"></span>
                        </a>
                        <ul id="reports-menu" class="collapse">
                            <li>
                                <a href="{{ url('admin/reports/reservations') }}" class="waves-effect">
                                    <i class="fa fa-table fa-fw" aria-hidden="true"></i>Reservations
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/reports/revenue') }}" class="waves-effect">
                                    <i class="fa fa-line-chart fa-fw" aria-hidden="true"></i>Revenue Reports
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- 
                    <li>
                        <a href="change-pictures.php" class="waves-effect"><i class="fa fa-image fa-fw" aria-hidden="true"></i>Change Pictures</a>
                    </li> 
                    <li>
                        <a href="{{ url('admin/profile') }}" class="waves-effect"><i class="fa fa-user fa-fw" aria-hidden="true"></i>Profile</a>
                    </li>--}}
                </ul>
            <div class="center p-20">
                
               {{-- <a href="#" class="btn btn-danger btn-block waves-effect waves-light">Log Out</a> --}}
               <a class="btn btn-danger btn-block waves-effect waves-light" href="{{ route('logout') }}"
                                   onclick="event.preventDefault();
                                                 document.getElementById('logout-form').submit();">
                 <i class="fa fa-sign-out"></i>Log Out
              </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
           </div>
       </div>
       <div id="page-wrapper">

            @yield('content')
            
        </div>
    <footer class="footer text-center"> {{ date('Y') }} &copy; King Parking </footer>
</div>
</div>

<script src="http://code.jquery.com/jquery-1.11.0.min.js"></script>

<!-- DataTables CSS and JS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap.min.css">
<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap.min.js"></script>

<script src="{{ asset('assets/admin/plugins/bower_components/jquery/dist/jquery.min.js') }}"></script>
<!-- Bootstrap Core JavaScript -->
<script src="{{ asset('assets/admin/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<!-- Menu Plugin JavaScript -->
<script src="{{ asset('assets/admin/plugins/bower_components/sidebar-nav/dist/sidebar-nav.min.js') }}"></script>
<!--slimscroll JavaScript -->
<script src="{{ asset('assets/admin/js/jquery.slimscroll.js') }}"></script>
<!--Wave Effects -->
<script src="{{ asset('assets/admin/js/waves.js') }}"></script>
<!--Counter js -->
<script src="{{ asset('assets/admin/plugins/bower_components/waypoints/lib/jquery.waypoints.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/bower_components/counterup/jquery.counterup.min.js') }}"></script>
<!-- chartist chart -->
{{-- <script src="{{ asset('assets/admin/plugins/bower_components/chartist-js/dist/chartist.min.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/bower_components/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.min.js') }}"></script> --}}
<!-- Sparkline chart JavaScript -->
<script src="{{ asset('assets/admin/plugins/bower_components/jquery-sparkline/jquery.sparkline.min.js') }}"></script>


<!-- Custom Theme JavaScript -->
<script src="{{ asset('assets/admin/js/custom.min.js') }}"></script>
<script src="{{ asset('assets/admin/js/dashboard1.js') }}"></script>
<script src="{{ asset('assets/admin/plugins/bower_components/toast-master/js/jquery.toast.js') }}"></script>
</body>

</html>