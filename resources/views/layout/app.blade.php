<!DOCTYPE html>
<html class="no-js" lang="en">
  <head>
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Laralink">
    <!-- Favicon Icon -->
    <link rel="icon" href="assets/img/favicon.png">
    <!-- Site Title -->
    <title>{{ $title ?? '' }} - {{ env('APP_NAME') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('assets/css/plugins/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/plugins/fontawesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/plugins/slick.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/plugins/animate.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/plugins/swiper.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/plugins/odometer.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/default.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
  </head>
  <body>
    <div class="cs_preloader cs_accent_color cs_white_bg">
      <div class="cs_preloader bg-white d-flex justify-content-center align-items-center">
        <div class="cs_preloader_in">
          <img src="assets/img/favicon.png" alt="Logo">
        </div>
      </div>
    </div>
    @livewire('public.component.header')

    {{ $slot }}
    @livewire('public.component.footer')
    <!-- Script -->
    <script src="{{ asset ('assets/js/plugins/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset ('assets/js/plugins/isotope.pkg.min.js') }}"></script>
    <script src="{{ asset ('assets/js/plugins/jquery.slick.min.js')}}"></script>
    <script src="{{ asset ('assets/js/plugins/odometer.js')}}"></script>
    <script src="{{ asset ('assets/js/plugins/ripples.min.js')}}"></script>
    <script src="{{ asset ('assets/js/plugins/wow.min.js')}}"></script>
    <script src="{{ asset ('assets/js/plugins/swiper.min.js')}}"></script>
    <script src="{{ asset ('assets/js/main.js')}}"></script>
  </body>
</html>
