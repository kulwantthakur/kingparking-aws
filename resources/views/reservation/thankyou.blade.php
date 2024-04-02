<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" id="csrf-token" content="{{ csrf_token() }}">
    <title>King Parking</title>
    <!-- site favicon -->
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logo/logo_blue.jpeg') }}">
     <!-- Global site tag (gtag.js) - Google Ads: 10829904137 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-10829904137"></script>

    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-LC563RVXJS');
      gtag('config', 'GTM-PQPBCF66');
      // gtag('config', 'AW-10829904137');
      // gtag('config', 'AW-11012097706');
      // gtag('config', 'AW-2381920186');

    </script>

    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
                new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
            'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-PQPBCF66');</script>
    <!-- End Google Tag Manager -->
    @include('partials.stylesheet')
    <style type="text/css">
      body{
        background-color: #e6e6ff;
      }
      .dvinner{
        margin-top: 3%;
        padding: 40px;
        /*box-shadow: 0px 0px 5px #e6e6e6;*/
      }
      .empty{
        height: 200px;
      }
    </style>
</head>
<body>

<!-- Google Tag Manager (noscript) -->
<noscript>
    <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PQPBCF66" height="0" width="0" style="display:none;visibility:hidden"></iframe>
</noscript>
<!-- End Google Tag Manager (noscript) -->

<div class="text-center main">
  <div class="col-md-2"></div>
  <div class="col-md-8 dvinner">
    <img width="200" src="{{ asset('assets/images/logo/logo_blue1.jpeg') }}">
    <h1 style="font-size: 50px; font-weight: bold;"><i style="color: green;" class="fa fa-check-circle"></i> Thank you!</h1>
    @if(!empty($reservation_number))
      <h3>Reservation Number: {{ $reservation_number }}</h3>
      <p style="font-size: 18px; margin-top: 40px;">
      Your reservation is successful! Please <a href="{{ url('') }}">click here</a> to continue to the website.</p>
    @else
    <p style="font-size: 18px; margin-top: 40px;">
      Your reservation updated successfully, Please check your email for more details.
      <br><a href="{{ url('') }}">click here</a> to continue to the website.</p>

    @endif
    </div>
  <div class="col-md-2"></div>
</div>
<div class="empty"></div>

@if(!empty($reservation_number))
<!-- Event snippet for Confirm Booking conversion page -->
<script>
  {{--gtag('event', 'conversion', {--}}
  {{--    'send_to': 'AW-10829904137/Q8HjCJqx_-gYEInyjKwo',--}}
  {{--    'value': 1.0,--}}
  {{--    'currency': 'USD',--}}
  {{--    'transaction_id': '{{ $reservation_number }}'--}}
  {{--});--}}

  {{--// Implement--}}
  {{--gtag('set', 'user_data', {--}}
  {{--"email": {{ $email }},--}}
  {{--"phone_number": {{ $phone }}--}}
  {{--});--}}
</script>

<script>
  {{--function gtag_report_conversion(url) {--}}
  {{--  var callback = function () {--}}
  {{--    if (typeof(url) != 'undefined') {--}}
  {{--      window.location = url;--}}
  {{--    }--}}
  {{--  };--}}
  
  {{--  gtag('event', 'conversion', {--}}
  {{--      'send_to': 'AW-10845400454/A902CMmI8LYDEIbbvrMo',--}}
  {{--      'transaction_id': '{{ $reservation_number }}',--}}
  {{--      'event_callback': callback--}}
  {{--  });--}}
  {{--  return false;--}}
  {{--}--}}
</script>

@endif
</body>
</html>