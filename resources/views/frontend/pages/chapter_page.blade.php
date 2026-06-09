@extends('frontend.layout.master')
@section('title', $chapter->chapter_name ." - Chapter")

@section('content')

<style>
    .magazines .events .magazine_link{
        text-decoration: none;
    }
</style>

  @includeIf('frontend.layout.navigation')


<nav aria-label="breadcrumb" class="breadcrumb">
    <h2 class="text-uppercase">{{ $chapter->chapter_name }}</h2>
</nav>

<div class="sub-section ssm-section" >
    <section class="upcoming_event py-5">
        <h2 class="text-center text-light mb-5">Members</h2>
      <div class="container">
        <div class="row">
            @forelse($members as $member)
            <div class="col-md-3 col-12">
                <div class="team-member">
                    <div class="team-img">
                        <img src="{{ $member->member->user[0]->photo }}" alt="team member" class="img-fluid w-100" style="height:250px">
                    </div>
                    <div class="team-hover">
                        <div class="desk">
                            <h4>Contact Info</h4>
                            <ul>
                            @if(!empty($member->member->user->fb_link))
                                <li><a href="{{ $member->member->user->fb_link }}" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                            @endif
    
                            @if(!empty($member->member->user[0]->insta_link))
                                <li><a href="{{ $member->member->user[0]->insta_link }}" target="_blank"><i class="fab fa-instagram"></i></a></li>
                            @endif
    
                            @if(!empty($member->member->user[0]->twt_link))
                                <li><a href="{{ $member->member->user[0]->twt_link }}" target="_blank"><i class="fab fa-twitter"></i></a></li>
                            @endif
    
                            @if(!empty($member->member->user[0]->in_link))
                                <li><a href="{{ $member->member->user[0]->in_link }}" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
                            @endif
    
                            @if(!empty($member->member->user[0]->skype_id))
                                <li><a href="{{ $member->member->user[0]->skype_id }}" target="_blank"><i class="fab fa-skype"></i></a></li>
                            @endif
                            @if(!empty($member->member->user[0]->whats_app_number))
                                <li><a><i title="{{ $member->member->user[0]->whats_app_number }}" class="fab fa-whatsapp" aria-hidden="true"></i></a></li>
                            @endif
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="team-title">
                    <h5>{{ $member->member->name }}</h5>
                    <span>{{ $member->designation }}</span>
                </div>
            </div>
            @empty
    
            <div class="col-12">
                {{--  <h4 class="text-center">No Member</h4>  --}}
            </div>
    
            @endforelse
        </div>
      </div>
    </section>
    <!-- event section end here -->
</div>



<div class="sub-section ssm-section" >
    <section class="upcoming_event py-5">
        <h2 class="text-center text-light mb-5">Contents</h2>
      <div class="container">
        <div class="row">
            
            @foreach($members as $member)
                @foreach(App\Models\FactContent::where('user_id',$member->member->id)->where('status','active')->get() as $content)
                    <div class="col-md-4 col-sm-6 py-3 wow fadeInUp events animate">
                        <div class="card" style="width: 18rem;">
                            <div class="event_img">
                                <img src="{{ $content->cover_image }}" class="card-img-top img-fluid w-100" alt="{{ $content->content_name }}">
                            </div>
                
                            <div class="card-body">
                                <h1 class="card-title">{{ $content->content_name }}</h1>
                                <p>{{ $content->user->name }}</p>
                                <a href="{{ route('content.view',[$content->content_slug]) }}" class="magazine_link"><span>See More</span></a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforeach

        </div>
      </div>
    </section>
    <!-- event section end here -->
</div>



<div class="sub-section ssm-section" >
    <section class="upcoming_event">
        <h2 class="text-center text-light mb-5">Videos</h2>
      <div class="container">
        <div class="row">

            @foreach($members as $member)
                @foreach(App\Models\FactVideo::where('user_id',$member->member->id)->where('status','active')->get() as $video)
                    <div class="col-md-3 col-lg-3 col-12 py-3 facts events animate">              
                        <div class="event_img">
                          <iframe width="100%" height="200px" src="https://www.youtube.com/embed/{{ $video->video_link }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                        <h1>{{ $video->video_title }}</h1>
                        <p>{{ $video->user->name }}</p>
                      </div>
                @endforeach
            @endforeach

        </div>
      </div>
    </section>
    <!-- event section end here -->
</div>


<div class="sub-section ssm-section" >
    <section class="upcoming_event py-5">
        <h2 class="text-center text-light mb-5">Blogs</h2>
      <div class="container">
        <div class="row">

            @foreach($members as $member)
                @foreach(App\Models\FactBlog::where('user_id',$member->member->id)->where('status','published')->get() as $blog)
                <div class="col-md-4 col-sm-6 py-3 wow fadeInUp events animate">
                    <div class="card" style="width: 18rem;">
                        <div class="event_img">
                            <img src="{{ $blog->cover_image }}" class="card-img-top img-fluid w-100" alt="{{ $blog->blog_title }}">
                        </div>
            
                        <div class="card-body">
                            <h1 class="card-title">{{ $blog->blog_title }}</h1>
                            <p>Writer: {{ $blog->user->name }}</p><br>
                            <p>Published Date: {{ Carbon\Carbon::make($blog->updated_at)->format('d M, y') }}</p>
                            <a href="{{ route('single.blog',[$blog->blog_slug]) }}" class="magazine_link"><span>See Details</span></a>
                        </div>
                    </div>
                </div>
                @endforeach
            @endforeach

        </div>
      </div>
    </section>
    <!-- event section end here -->
</div>



<div class="sub-section ssm-section" >
    <section class="upcoming_event py-5">
        <h2 class="text-center text-light mb-5">Blogs</h2>
      <div class="container">
        <div class="row">

            @foreach($members as $member)
                @foreach(App\Models\Event::where('user_id',$member->member->id)->where('status','active')->get() as $event)
                <div class="col-md-4 col-sm-6 py-3 wow fadeInUp events animate">
              
                    @if(Carbon\Carbon::now()->format('Y-m-d') < $event->event_start_date)
                    <h5>upcoming events</h5>
                    @elseif(Carbon\Carbon::now()->format('Y-m-d') <= $event->event_end_date)
                    <h5>ongoing events</h5>
                    @elseif(Carbon\Carbon::now()->format('Y-m-d') > $event->event_end_date)
                    <h5>recent events</h5>
                    @endif
      
                    <div class="event_img">
                      <img src="{{ $event->cover_image }}" class="img-fluid w-100" alt="{{ $event->event_name }}">
                    </div>
                    <h1>{{ $event->event_name }}</h1>
                  
                    @if(Carbon\Carbon::now()->format('Y-m-d') < $event->event_start_date)
                    <a href="{{ route('show.event',[$event->event_slug]) }}">Show Details</a>
                    @elseif(Carbon\Carbon::now()->format('Y-m-d') <= $event->event_end_date)
                    <a href="{{ route('show.event',[$event->event_slug]) }}">Show Details</a>
                    @elseif(Carbon\Carbon::now()->format('Y-m-d') > $event->event_end_date)
                    <a href="{{ route('show.event',[$event->event_slug]) }}">Show Details</a>
                    @endif
      
                    <span style="color:#fff">{{ Carbon\Carbon::make($event->event_start_date)->format('d M, y') }} – {{ Carbon\Carbon::make($event->event_end_date)->format('d M, y') }}</span>
                </div>
                @endforeach
            @endforeach

        </div>
      </div>
    </section>
    <!-- event section end here -->
</div>




@endsection