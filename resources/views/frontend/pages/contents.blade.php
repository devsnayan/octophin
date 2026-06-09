@extends('frontend.layout.master')
@section('title','Contents')

@section('content')



<style>
    .magazines .events .magazine_link{
        text-decoration: none;
    }
</style>

  @includeIf('frontend.layout.navigation')


<nav aria-label="breadcrumb" class="breadcrumb">
    <h2>All Contents</h2>
</nav>

<div class="sub-section ssm-section" >
    <section class="upcoming_event py-5">
      <div class="container">
        <div class="row">

            @forelse($contents as $content)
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
            @empty
                <div class="col-md-12 py-3 facts text-center events animate">
                    <h1>No Content Published Yet....</h1>
                </div>
            @endforelse

        </div>
      </div>
    </section>
    <!-- event section end here -->
</div>


@endsection