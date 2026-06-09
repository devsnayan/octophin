@extends('frontend.layout.master')
@section('title','Events')

@section('content')

<style>
    .magazines .events .magazine_link{
        text-decoration: none;
    }
</style>

@includeIf('frontend.layout.navigation')

<nav aria-label="breadcrumb" class="breadcrumb">
    <h2>{{ __('events.all_events') }}</h2>
</nav>

<div class="sub-section ssm-section" >
    <section class="upcoming_event py-5">
      <div class="container">
        <div class="row">

            @forelse($events as $event)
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
                <div class="col-md-12 py-3 facts text-light text-center events animate">
                    <h1>{{ __('events.no_event') }}</h1>
                </div>
            @endforelse

        </div>
      </div>
    </section>
    <!-- event section end here -->
</div>



@endsection