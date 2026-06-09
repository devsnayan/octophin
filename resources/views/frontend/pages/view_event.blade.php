@extends('frontend.layout.master')
@section('title','Event Details')

@section('content')

  @includeIf('frontend.layout.navigation')

  <nav aria-label="breadcrumb" class="breadcrumb" style="background-image: url('{{ $event->cover_image }}">
    <h2>{{ __('event_part.details') }}</h2>
</nav>


<div class="sub-section ssm-section" >
    <section class="upcoming_event ">
      <div class="container py-5">
       <div class="row">
        <div class="col-md-6"></div>

           <div class="col-md-10 content text-center m-auto">
                <h1 class="text-capitalize"><h1>{{ __('events.'.$event->event_slug.'_name') }}</h1></h1>
                <h4 style="color: #ff8e6e; text-transform: capitalize"><b>From:</b> {{ Carbon\Carbon::make($event->event_start_date)->format('d M, y') }} <span class="text-light mx-4">To</span> {{ Carbon\Carbon::make($event->event_end_date)->format('d M, y') }}</h4>
                <p class="pt-4">{{ __('events.'.$event->event_slug.'_des') }}</p>

                @if(Carbon\Carbon::now()->format('Y-m-d') < $event->event_start_date)
                    <a href="{{ route('event.registration',[$event->event_slug]) }}" class="btn btn-custom mt-5">{{ __('event_part.register') }}</a>
                @else
                <a class="btn btn-custom mt-5" style="cursor: help;">{{ __('event_part.register_closed') }}</a>
                @endif
            
           </div>
       </div>

      </div>
    </section>
</div>
    
@endsection    