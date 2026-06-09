<div class="sub-section ssm-section">
    <section class="who-we-are"> 
      <div class="line">
        <span></span>
      </div>
      <div class="container">
        <div class="row animate wow fadeInUp">
          <div class="col-md-12 text-center">
            <h1>{{ __('who_we_are.title') }}</h1>
          </div>
          <div class="col-md-9 m-auto text-center who-we-are-content">
            <p>{{ __('who_we_are.pera_one') }}</p>

            <p>{{ __('who_we_are.pera_two') }}</p>

            <p>{{ __('who_we_are.pera_three') }}</p>

            <a href="{{ route('front.membership') }}" class="btn btn-who">{{ __('who_we_are.join') }}</a>
          </div>
        </div>
        
          <!-- <div class="row animate">
            <div class="col-md-3 OCTOPHIN">
              <h2>{{ __('who_we_are.oct_educators') }}: </h2>
            </div>
          </div> -->
          <div class="row pt-4 animate">
            <div class="col-md-4 wow fadeInUp educators">
              <h5>{{ __('who_we_are.oct_educators') }}:</h5>
              <div class="count">
                <span class="counter">{{ $volunteers }}</span><span>+</span>
              </div>
              <h5>{{ __('who_we_are.volunteers') }}</h5>
            </div>
  
            <div class="col-md-4 wow fadeInUp educators">
              {{-- <h5>from</h5> --}}
              <br><br>
              <div class="count">
                <span class="counter">{{ $educators }}</span><span>+</span>
              </div>
              <h5>{{ __('who_we_are.educators') }}</h5>
            </div>
  
            <div class="col-md-4 wow fadeInUp educators">
              {{-- <h5>from</h5> --}}
              <br><br>
              <div class="count">
                <span class="counter">{{ $students }}</span><span>+</span>
              </div>
              <h5>{{ __('who_we_are.student') }}</h5>
            </div> 

        </div>
      </div>
    </section>
  </div>