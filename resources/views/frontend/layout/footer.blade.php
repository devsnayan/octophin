
      <footer class="py-5">
        <div class="container">
          <div class="row">
            <div class="col-md-4 wow fadeInUp col-sm-6 col-6">
              <div class="info animate">
                <h1>info</h1>
                <ul>
                  <li>
                    <a href=""> About Us</a>
                  </li>
                  <li>
                    <a href="">Our History</a>
                  </li>
                  <li>
                    <a href="">Projects</a>
                  </li>
                  <li>
                    <a href="">Events</a>
                  </li>
                </ul>
              </div>
            </div>

            <div class="col-md-4 wow fadeInUp col-sm-6 col-6">
              <div class="info animate">
                <h1>Action</h1>
                <ul>
                  <li>
                    <a href="{{ route('front.membership') }}">  {{ __('navigation.join') }}</a>
                  </li>
                  <li>
                    <a href="{{ route('login') }}">{{ __('navigation.login') }}</a>
                  </li>
                  <li>
                    <a href="">Donate</a>
                  </li>
                </ul>
              </div>
            </div>

            <div class="col-md-4 wow fadeInUp col-12 social-col">
              <div class="footer-social-icon animate">
                <ul>
                  <li><a href="mailto:octophin2020@gmail.com"><i class="far fa-envelope"></i></a></li>
                  <li><a href="https://www.facebook.com/Octophin-104081561310550"><i class="fab fa-facebook-f"></i></a></li>
                  <li><a href="https://twitter.com/Octophin1"><i class="fab fa-twitter"></i></a></li>
                  <li><a href="https://instagram.com/octophin2020"><i class="fab fa-instagram"></i></a></li>
              </ul>
              </div>
          
              {{--  <p class="animate">Lorem ipsum dolor sit amet consectetur adipisicing elit. Eos reiciendis magni veniam ipsum totam, nostrum sunt impedit ullam et quis ipsa odit qui nobis nam.</p>  --}}
              <form action="" class="animate" data-animate="fadeInUp" data-offset="50" data-duration="1.5s" data-delay="0s">
                <div class="form-group">
                  <input type="email" placeholder="Email Address">
                </div>
                <div class="form-group">
                  <input type="submit" value="Sign Up">
                </div>
              </form>

            </div>
          </div>
        </div>
      </footer>

<!-- Scrollable modal -->


<!-- Button trigger modal -->

    <script src="{{ asset('frontend/layout/js/jquery.min.js') }}"></script>
    <script src="{{ asset('frontend/layout/js/popper.min.js') }}" ></script>
    <script src="{{ asset('frontend/layout/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('frontend/layout/js/waypoints.min.js') }}"></script>
    <script src="{{ asset('backend/assets/plugins/bootstrap-tagsinput/bootstrap-tagsinput.min.js') }}"></script>
    <script src="{{ asset('frontend/layout/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('frontend/layout/js/jquery.scroll-sub-menu.min.js') }}"></script>
    <script src="{{ asset('frontend/layout/js/jquery.ripples-min.js') }}"></script>
    <script src="{{ asset('frontend/layout/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('frontend/layout/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('frontend/layout/js/wow.min.js') }}"></script>
    <script src="{{ asset('frontend/layout/js/jquery.scrolla.min.js') }}"></script>
    <script src="{{ asset('frontend/layout/js/script.js') }}"></script>
  </body>
</html>