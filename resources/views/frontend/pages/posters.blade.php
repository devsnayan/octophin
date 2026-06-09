@extends('frontend.layout.master')
@section('title','Posters')

@section('content')

<style>
    .magazines .events .magazine_link{
        text-decoration: none;
    }
</style>

  @includeIf('frontend.layout.navigation')

<nav aria-label="breadcrumb" class="breadcrumb">
    <h2>All Posters</h2>
</nav>

<div class="sub-section ssm-section" >
    <section class="upcoming_event py-5">
      <div class="container">
        <div class="row">

            @forelse($posters as $poster)
                <div class="col-md-4 col-sm-6 py-3 wow fadeInUp events animate">
                    <div class="card" style="width: 18rem;">
                        <div class="event_img">
                            <img src="{{ $poster->featured_image }}" class="card-img-top img-fluid w-100" alt="{{ $poster->poster_title }}">
                        </div>
            
                        <div class="card-body">
                            <h1 class="card-title">{{ $poster->poster_title }}</h1>
                            <a href="{{ route('poster.gallery',[$poster->poster_slug]) }}" class="magazine_link"><span>See Gallery</span></a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-md-12 py-3 facts text-center events animate">
                    <h1>No Poster Published Yet....</h1>
                </div>
            @endforelse

        </div>
      </div>
    </section>
    <!-- event section end here -->
</div>



@endsection