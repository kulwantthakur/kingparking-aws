<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Admin King Parking</title>
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/logo/logo.png') }}">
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
    <!-- color CSS -->
    <link href="{{ asset('assets/admin/css/colors/default.css') }}" id="theme" rel="stylesheet">
</head>

<body>
<section id="wrapper" class="new-login-register" style="background-color: #13024b;">
      <div class="login-box" style="border-radius: 10px;">
        <div class="white-box" style="border-radius: 10px;">
            <h2 class="text-center box-title m-b-0">Log In to Admin</h2><hr>
            @if ($errors->any())
                @php
                    $collection = collect($errors->all());
                    $errors = $collection->unique();
                @endphp
                <div class="alert alert-danger">
                @foreach ($errors as $error)
                  {{ $error }}
                @endforeach
                </div>
            @endif
          <form class="form-horizontal new-lg-form" id="loginform" method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group  m-t-20">
              <div class="col-xs-12">
                <label>Email Address</label>
                <input class="form-control" name="email" type="text" required="" placeholder="Email Address">
              </div>
            </div>
            <div class="form-group">
              <div class="col-xs-12">
                <label>Password</label>
                <input class="form-control" name="password" type="password" required="" placeholder="Password">
              </div>
            </div>
            
            <div class="form-group text-center m-t-20">
              <div class="col-xs-12">
                <button class="btn btn-info btn-lg btn-block btn-rounded text-uppercase waves-effect waves-light" name="login" type="submit">Log In</button>
              </div>
            </div>
          </form>
        </div>
    </div>
</section>
    <script src="{{ asset('assets/admin/plugins/bower_components/jquery/dist/jquery.min.js') }} "></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="{{ asset('assets/admin/bootstrap/dist/js/bootstrap.min.js') }} "></script>
    <!-- Menu Plugin JavaScript -->
    <script src="{{ asset('assets/admin/plugins/bower_components/sidebar-nav/dist/sidebar-nav.min.js') }} "></script>
    <!--slimscroll JavaScript -->
    <script src="{{ asset('assets/admin/js/jquery.slimscroll.js') }} "></script>
    <!--Wave Effects -->
    <script src="{{ asset('assets/admin/js/waves.js') }} "></script>
    <!--Counter js -->
    <script src="{{ asset('assets/admin/plugins/bower_components/waypoints/lib/jquery.waypoints.js') }} "></script>
    <script src="{{ asset('assets/admin/plugins/bower_components/counterup/jquery.counterup.min.js') }} "></script>
    <!-- chartist chart -->
    <script src="{{ asset('assets/admin/plugins/bower_components/chartist-js/dist/chartist.min.js') }} "></script>
    <script src="{{ asset('assets/admin/plugins/bower_components/chartist-plugin-tooltip-master/dist/chartist-plugin-tooltip.min.js') }}"></script>
    <!-- Sparkline chart JavaScript -->
    <script src="{{ asset('assets/admin/plugins/bower_components/jquery-sparkline/jquery.sparkline.min.js') }} "></script>
    <!-- Custom Theme JavaScript -->
    <script src="{{ asset('assets/admin/js/custom.min.js') }} "></script>
    <script src="{{ asset('assets/admin/js/dashboard1.js') }} "></script>
    <script src="{{ asset('assets/admin/plugins/bower_components/toast-master/js/jquery.toast.js') }} "></script>
</body>
</html>