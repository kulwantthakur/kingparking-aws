<!-- meta tags and other links -->
<!DOCTYPE html>
<html lang="en" class="load-full-screen">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ isset($title) ? $title : 'Find Cheap & Affordable Airport Parking '.date('Y').' | King Parking'; }}</title>
    <meta name="title" content="{{ isset($meta_title) ? $meta_title : 'King Parking is the leader in affordable offsite airport parking.'; }}">
    <meta name="description" content="{{ isset($description) ? $description : 'King Parking is the leader in affordable offsite airport parking. We provide an easy way to save time with our alternative to parking at the airport.'; }}">
    <meta name="keywords" content="parking, airport parking, long term parking, cheap airport parking, miami cruise port parking, parking near airport, port everglades parking, cape liberty cruise port parking, tampa cruise port parking, cruise port parking, cheap cruise port parking, sea port parking, atlanta (atl) airport parking, newark (ewr) airport parking">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" id="csrf-token" content="{{ csrf_token() }}">
    <!-- site favicon -->
    <meta name="facebook domain verification" content="sawymsw8b2rjyjj3izc9yb02u97q9c" />
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logo/logo_blue.jpeg') }}">
  <script type='application/ld+json'> 
    {
      "@context": "http://www.schema.org",
      "@type": "WebSite",
      "name": "King Parking",
      "alternateName": "parking, airport parking, long term parking, cheap airport parking, miami cruise port parking, parking near airport, port everglades parking, cape liberty cruise port parking, tampa cruise port parking, cruise port parking, cheap cruise port parking, sea port parking, atlanta (atl) airport parking, newark (ewr) airport parking",
      "url": "https://kingparking.us/"
    }
 </script>

    <!-- Global site tag (gtag.js) - Google Ads: 10829904137 -->
    <script defer async rel="preload" src="https://www.googletagmanager.com/gtag/js?id=AW-10829904137"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-LC563RVXJS');
      gtag('config', 'GTM-PQPBCF66');
      gtag('config', 'GTM-PNWKLSXG');
    </script>

    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
                new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
            'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-PQPBCF66');</script>
    <!-- End Google Tag Manager -->

    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
                new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
            'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-PNWKLSXG');</script>
    <!-- End Google Tag Manager -->

    <!-- tiktok pixel code -->
    <script>
//       !function (w, d, t) {
//         w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++
// )ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var i="https://analytics.tiktok.com/i18n/pixel/events.js";ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=i,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};n=document.createElement("script");n.type="text/javascript",n.async=!0,n.src=i+"?sdkid="+e+"&lib="+t;e=document.getElementsByTagName("script")[0];e.parentNode.insertBefore(n,e)};
      
//         ttq.load('CBP89CRC77UB6N07URG0');
//         ttq.page();
//       }(window, document, 'ttq');
  </script>
  <!-- tiktok pixel code end -->

    @include('partials.stylesheet')

    {{-- @if(request()->route()->getName()=="home") --}}
    <style type="text/css">
      .transparent-menu .navbar-nav > li > a {
        color: white !important;
    }
    </style>
    {{-- @endif --}}

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

</head>
<body class="load-full-screen">

<!-- Google Tag Manager (noscript) -->
<noscript>
    <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PQPBCF66" height="0" width="0" style="display:none;visibility:hidden"></iframe>
    <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PNWKLSXG" height="0" width="0" style="display:none;visibility:hidden"></iframe>
</noscript>
<!-- End Google Tag Manager (noscript) -->

<!-- BEGIN: PRELOADER -->
@if(Request::segment(2)!="summary")
<div id="loader" class="load-full-screen">
    <div class="loading-animation">
        <span><i class="fa fa-plane"></i></span>
        {{-- <span><i class="fa fa-bed"></i></span> --}}
        <span><i class="fa fa-ship"></i></span>
    </div>
</div>
@endif
<!-- END: PRELOADER -->

<!-- BEGIN: SITE-WRAPPER -->
<div class="site-wrapper">
    @include('partials.header')
        @yield('content')
    @include('partials.footer')
</div>
<!-- END: SITE-WRAPPER -->

@include('partials.script')
@include('partials.notify')
</body>
</html>
