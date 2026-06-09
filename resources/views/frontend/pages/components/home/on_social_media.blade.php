<div class="sub-section ssm-section">
    <section class="social-media py-5">
      <div class="container">
        <h1>{{ __('get_involved.octophin_media') }}</h1>
        <div class="row">
          <div class="col-md-8 wow fadeInUp">
            <div class="row rows">

              <div class="column">
                @if(!empty($socials[0]->social_image))
                <a href="{{ $socials[0]->social_link }}" target="_blank"><img src="{{ $socials[0]->social_image }}"  alt=""></a>
                @endif
                @if(!empty($socials[3]->social_image))
                <a href="{{ $socials[3]->social_link }}" target="_blank"><img src="{{ $socials[3]->social_image }}" alt=""></a>
                @endif

                @if(!empty($socials[6]->social_image))
                <a href="{{ $socials[6]->social_link }}" target="_blank"> <img src="{{ $socials[6]->social_image }}" alt=""></a>
                @endif
              </div>

              <div class="column">
                @if(!empty($socials[1]->social_image))
                <a href="{{ $socials[1]->social_link }}" target="_blank"><img src="{{ $socials[1]->social_image }}" alt=""></a>
                @endif
                @if(!empty($socials[4]->social_image))
                <a href="{{ $socials[4]->social_link }}" target="_blank"><img src="{{ $socials[4]->social_image }}" alt=""></a>
                @endif
                @if(!empty($socials[7]->social_image))
                <a href="{{ $socials[7]->social_link }}" target="_blank"><img src="{{ $socials[7]->social_image }}" alt=""> </a>
                @endif
              </div>
              <div class="column">
                @if(!empty($socials[2]->social_image))
                <a href="{{ $socials[2]->social_link }}" target="_blank"><img src="{{ $socials[2]->social_image }}" alt=""></a>
                @endif
                @if(!empty($socials[5]->social_image))
                <a href="{{ $socials[5]->social_link }}" target="_blank"> <img src="{{ $socials[5]->social_image }}" alt=""></a>
                @endif
                @if(!empty($socials[8]->social_image))
                <a href="{{ $socials[8]->social_link }}" target="_blank"> <img src="{{ $socials[8]->social_image }}" alt=""></a>
                @endif
              </div>
    
          </div>
          </div>
          <div class="col-md-4 wow fadeInUp">
            <div class="twitter_feed">
              <ul>
                @if(!empty($socials[0]->media_description))
                <li>
                  <div class="tweet-text-wrapper">
                    <p>{{ $socials[0]->media_description }}</p>
                    <time>{{ Carbon\Carbon::make($socials[0]->created_at)->format('M d, Y, h:i A') }}</time>
                  </div>
                </li>
                @endif
                @if(!empty($socials[1]->media_description))
                <li>
                  <div class="tweet-text-wrapper">
                    <p>{{ $socials[1]->media_description }}</p>
                    <time>{{ Carbon\Carbon::make($socials[1]->created_at)->format('M d, Y, h:i A') }}</time>
                  </div>
                </li>
                @endif
                @if(!empty($socials[2]->media_description))
                <li>
                  <div class="tweet-text-wrapper">
                    <p>{{ $socials[2]->media_description }}</p>
                    <time>{{ Carbon\Carbon::make($socials[2]->created_at)->format('M d, Y, h:i A') }}</time>
                  </div>
                </li>
                @endif
                @if(!empty($socials[3]->media_description))
                <li>
                  <div class="tweet-text-wrapper">
                    <p>{{ $socials[3]->media_description }}</p>
                    <time>{{ Carbon\Carbon::make($socials[3]->created_at)->format('M d, Y, h:i A') }}</time>
                  </div>
                </li>
                @endif
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>