<div class="sub-section ssm-section">
  <section class="upcoming_event facts-section pb-5">
    <div class="line">
      <span></span>
    </div>
    <div class="container">
      <div class="row">
        <div class="col-md-12 wow fadeInUp heading text-center">
          <h1>{{ __('facts.title') }}</h1>
        </div>
      </div>
      <div class="row pt-5">
        <div class="col-md-12 wow fadeInUp  text-center">
          <h2>{{ __('facts.recent_content') }}</h2>
        </div>
      </div>
        <div class="owl-carousel wow fadeInUp owl-theme contens">

          @foreach ($contents as $content)
            <div class="py-3 facts events animate">
              <div class="event_img">
                <img src="{{ $content->cover_image }}" class="img-fluid w-100" alt="">
              </div>
              <h1>{{ __('contents.name_'.$content->content_slug) }}</h1>
{{--              <p><b>Author:</b> {{ __('contents.auth_'.$content->content_slug) }}</p>--}}
              <p><b>Author:</b> {{ $content->user->name }}</p>
              <span><a href="{{ url('content/'.$content->content_slug) }}">{{ __('facts.see_more') }}</a></span>
            </div>
          @endforeach
      </div>

      <div class="row pt-5 wow fadeInUp">
        <div class="col-12 text-center">
          <a href="{{ route('front.content') }}" class="btn btn-event">{{ __('facts.all_content') }}</a>
        </div>
      </div>

      <div class="line">
        <span></span>
      </div>

      <div class="row pt-5">
        <div class="col-md-12 wow fadeInUp text-center">
          <h2>{{ __('facts.recent_video') }}</h2>
        </div>
      </div>

      <div class="owl-carousel wow fadeInUp owl-theme contens">
        @foreach($videos as $video)
        <div class="py-3 facts events animate">
          <div class="event_img">
            <iframe width="100%" height="200px" src="https://www.youtube.com/embed/{{ $video->video_link }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
          </div>
          <h1>{{ __('videos.title'.$video->video_slug) }}</h1>
        </div>
        @endforeach
      </div>

    <div class="row pt-5">
      <div class="col-12 wow fadeInUp text-center">
        <a href="{{ route('front.video') }}" class="btn btn-event">{{ __('facts.all_videos') }}</a>
      </div>
    </div>


    </div>
  </section>
</div>
