@extends('frontend.layout.master')
@section('title','News')

@section('content')

  @includeIf('frontend.layout.navigation')

<!-- Magazine breadcumb part start here -->
<nav aria-label="breadcrumb" class="breadcrumb">
    <h2>All News</h2>
</nav>
<!-- Magazine breadcumb part end here -->

<div class="sub-section ssm-section">

  <section class="upcoming_event py-5">
    <div class="container">

      <div class="row">

        @forelse($news as $news)
        <div class="col-md-4 col-sm-6 py-3 wow fadeInUp events animate">
          <div class="event_img">
            <img src="{{ $news->cover_image }}" class="img-fluid w-100" alt="">
            <div class="calender">
              <div class="date">
                <h3>{{ Carbon\Carbon::make($news->created_at)->format('M') }}</h3>
                <h2>{{ Carbon\Carbon::make($news->created_at)->format('d') }}</h2>
              </div>
            </div>
          </div>
          <h1><a href="{{ 'news/'.$news->news_slug }}" style="text-decoration: none; color: #fff">{{ $news->news_headline }}</a></h1>
        </div>
        @empty
            <div class="col-12 py-3 wow fadeInUp events animate">
                <h1>No News Published Yet..</h1>
            </div>
        @endforelse


  </section>
</div>



@endsection