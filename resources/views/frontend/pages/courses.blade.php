@extends('frontend.layout.master')
@section('title','Courses')

@section('content')

  @includeIf('frontend.layout.navigation')

<!-- Magazine breadcumb part start here -->
<nav aria-label="breadcrumb" class="breadcrumb">
    <h2>All Courses</h2>
</nav>
<!-- Magazine breadcumb part end here -->

<div class="sub-section ssm-section">

  <section class="upcoming_event py-5">
    <div class="container">

      <div class="row">

        @forelse($courses as $course)
        <div class="col-md-4 col-sm-6 py-3 wow fadeInUp events animate">
          <div class="event_img">
            <img src="{{ $course->cover_image }}" class="img-fluid w-100" alt="">
          </div>
          <h1 class="text-capitalize">{{ $course->course_title }}</h1>
          <a href="{{ url('course/'.$course->course_slug) }}" style="text-decoration: none; color:#FF8E6E; font-weight: bold">see details</a>
        </div>
        @empty
            <div class="col-12 py-3 wow fadeInUp events animate">
                <h1>No Courses Available</h1>
            </div>
        @endforelse


  </section>
</div>




@endsection