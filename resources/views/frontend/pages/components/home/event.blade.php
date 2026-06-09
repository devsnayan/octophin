
<div class="sub-section ssm-section" >
    <section class="upcoming_event py-5">
      <div class="container">
        <div class="row">
          <div class="col-md-12 text-center wow fadeInUp">
            <h1 style="font-family: 'Poppins', sans-serif;
            text-transform: capitalize;
            color: #ff8e6e;
            font-size: 40px;
            font-weight: 700; margin-bottom: 25px">{{ __('events.title') }}</h1>
          </div>
        </div>
        <div class="row">
          @forelse ($events as $event)
            <div class="col-md-4 col-sm-6 py-3 wow fadeInUp events animate">
              
              @if(Carbon\Carbon::now()->format('Y-m-d') < $event->event_start_date)
              <h5>{{ __('events.coming') }}</h5>
              @elseif(Carbon\Carbon::now()->format('Y-m-d') <= $event->event_end_date)
              <h5>{{ __('events.ongoing') }}</h5>
              @elseif(Carbon\Carbon::now()->format('Y-m-d') > $event->event_end_date)
              <h5>{{ __('events.recent') }}</h5>
              @endif

              <div class="event_img">
                <img src="{{ $event->cover_image }}" class="img-fluid w-100" alt="{{ $event->event_name }}">
              </div>
              <h1>{{ __('events.'.$event->event_slug.'_name') }}</h1>
          
              <a href="{{ route('show.event',[$event->event_slug]) }}">{{ __('events.show') }}</a>

              <span style="color:#fff">{{ Carbon\Carbon::make($event->event_start_date)->format('d M, Y') }} – {{ Carbon\Carbon::make($event->event_end_date)->format('d M, Y') }}</span>
            </div>
          @empty
            <div class="col-12 text-center text-light wow fadeInUp animate">
               <h5>{{ __('events.no_event') }}</h5>
            </div>
          @endforelse
         
        </div> 

        @if(App\Models\Event::count() > 0)
        <div class="row pt-5">
          <div class="col-12 wow fadeInUp text-center animate">
            <a href="{{ route('all.events') }}" class="btn btn-event">{{ __('events.view_events') }}</a>
          </div>
        </div>
        @endif
      </div>
    </section>
    
</div>