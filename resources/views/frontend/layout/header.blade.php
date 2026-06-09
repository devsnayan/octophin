<!doctype html>
<html>
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <meta name="description" content="Octophin is a global, non-profit organization where a crowd of young ocean-activists is working towards an ocean-aware planet. Our mission is to spread ocean-knowledge among more and more people & to promote awareness for conserving ocean's health & abundance.">
      <meta name="keywords" content="octophin, octopin, octophin bangladesh,ocean literacy,ocean education,bangladesh ocean, ocean education in bangla, oceanography,marine science, fisheries, ocean activist,climate,sea level rise,climate change,blue economy, mission blue, blue green,ocean activist,octo">
      <meta name="author" content="Octophin - An Organization">
      <meta property="og:url" content="https://octophin.org" />
      <meta property="og:type" content="webpage" />
      <meta property="og:title" content="Octophin" />
      <meta property="og:description" content="Octophin is a global, non-profit organization where a crowd of young ocean-activists is working towards an ocean-aware planet. Our mission is to spread ocean-knowledge among more and more people & to promote awareness for conserving ocean's health & abundance." />
      <meta property="og:image" content="https://octophin.org/frontend/layout/images/finaaaal-with-text-last.png" />
      <meta name="twitter:card"content="summary" />
      <meta name="twitter:title"content="Octophin" />
      <meta name="twitter:site"content="@Octophin1" />
    <title>@yield('title') | Octophin</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400&family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/layout/css/bootstrap.min.css') }}">
    <!-- jquery css -->
    <link rel="stylesheet" href="{{ asset('frontend/layout/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/layout/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/layout/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/layout/css/scroll-sub-menu.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/layout/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/layout/css/animate.css') }}">
    <link href="{{ asset('backend/assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css') }}" rel="stylesheet" type="text/css"/>
    <!-- style css -->
    <link rel="stylesheet" href="{{ asset('frontend/layout/css/events.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/layout/css/megazine.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/layout/css/content.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/layout/css/registration.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/layout/css/signup.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/layout/css/gov.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/layout/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/layout/css/media.css') }}">

    <style>
      .bootstrap-tagsinput{
        background-color: #00089B!important;
        box-shadow: inset 0 1px 1px rgba(0, 0, 0, 1);
      }
    </style>

  </head>
  <body>

<!-- top header part here -->
<div id="cont2" class="section">
<!-- top header part here -->
  <div class="sub-section ssm-section">
    <section class="top-header animate">
      <div class="container">
          <div class="row align-items-center">
              <div class="col-md-5 col-lg-3 col-sm-6 col-10 login wow fadeInUp">
                  <ul>
                    @guest
                      <li> <a href="{{ route('login') }}"> @lang('navigation.login') </a></li>
                      <li> <a href="{{ route('front.membership') }}">{{ __('navigation.join') }} </a></li>
                    @else
                      <li> <a href="{{ route('home') }}">{{ __('navigation.dashboard') }}</a></li>
                    @endguest
                      <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          {{ __('navigation.language') }}
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                          <a class="dropdown-item" href="{{ url('locale/en') }}">{{ __('navigation.en') }}</a>
                           <a class="dropdown-item" href="{{ url('locale/bn') }}">{{ __('navigation.bn') }}</a>
                        </div>
                      </li>
                  </ul>
              </div>
              <div class="col-md-6 col-sm-6 col-lg-5 col-10 wow fadeInUp  ml-auto social-icon">
                  <ul>
                      <li>
                        <a href="mailto:octophin2020@gmail.com">
                          <i class="far fa-envelope"></i>
                        </a>
                        <span>{{ __('navigation.email') }}</span>
                    </li>
                    <li>
                      <a href="https://www.facebook.com/Octophin-104081561310550" target="_blank">
                        <i class="fab fa-facebook-f"></i>
                      </a>
                      <span>{{ __('navigation.facebook') }}</span>
                    </li>
                    <li>
                      <a href="https://twitter.com/Octophin1" target="_blank">
                        <i class="fab fa-twitter"></i>
                      </a>
                     <span>{{ __('navigation.twitter') }}</span>
                    </li>
                    {{--  <li>
                      <a href="">
                        <i class="fab fa-linkedin-in"></i>
                      </a>
                      <span>Linkedin</span>
                     </li>  --}}
                     <li>
                      <a href="https://instagram.com/octophin2020" target="_blank">
                        <i class="fab fa-instagram"></i>
                      </a>
                      <span>{{ __('navigation.instagram') }}</span>
                     </li>
                  </ul>
              </div>
          </div>
      </div>
    </section>

    <!-- top header end here -->
