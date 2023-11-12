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
      gtag('config', 'AW-10829904137');
      gtag('config', 'AW-11012097706');
      gtag('config', 'AW-2381920186');
    </script>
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
  gtag('event', 'conversion', {
      'send_to': 'AW-10829904137/Q8HjCJqx_-gYEInyjKwo',
      'value': 1.0,
      'currency': 'USD',
      'transaction_id': '{{ $reservation_number }}'
  });

  // Implement
  gtag('set', 'user_data', {
  "email": {{ $email }},
  "phone_number": {{ $phone }}
  });
</script>

<script>
  function gtag_report_conversion(url) {
    var callback = function () {
      if (typeof(url) != 'undefined') {
        window.location = url;
      }
    };
  
    gtag('event', 'conversion', {
        'send_to': 'AW-10845400454/A902CMmI8LYDEIbbvrMo',
        'transaction_id': '{{ $reservation_number }}',
        'event_callback': callback
    });
    return false;
  }
</script>

@endif
</body>
</html>