@extends('frontend.layout.master')
@section('title','Videos')

@section('content')



<style>
    .magazines .events .magazine_link{
        text-decoration: none;
    }
</style>

  @includeIf('frontend.layout.navigation')


<nav aria-label="breadcrumb" class="breadcrumb">
    <h2>All Videos</h2>
</nav>

<div class="sub-section ssm-section" >
    <section class="upcoming_event py-5">
      <div class="container">
        <div class="row">

            @forelse($videos as $video)
            <div class="col-md-3 col-lg-3 col-12 py-3 facts events animate">              
              <div class="event_img">
                <a href="https://www.youtube.com/watch?v={{ $video->video_link }}"><iframe width="100%" height="200px" src="https://www.youtube.com/embed/{{ $video->video_link }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></a>
              </div>
              <h1>{{ $video->video_title }}</h1>
            </div>
            @empty
                <div class="col-md-12 py-3 facts text-center events animate">
                    <h1>No Video Published Yet....</h1>
                </div>
            @endforelse

        </div>
      </div>
    </section>
    <!-- event section end here -->
</div>


@endsection