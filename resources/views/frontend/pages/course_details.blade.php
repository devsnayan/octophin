@extends('frontend.layout.master')
@section('title','Course Details')

@section('content')

  @includeIf('frontend.layout.navigation')

  <nav aria-label="breadcrumb" class="breadcrumb" style="background-image: url('{{ $course->cover_image }}">
    <h2>Course Details</h2>
</nav>


<div class="sub-section ssm-section" >
    <section class="upcoming_event ">
      <div class="container py-5">
       <div class="row">
           <div class="col-md-6"></div>

           <div class="col-md-10 content text-center m-auto">
                <h1 class="text-capitalize">{{ $course->course_title }}</h1>
                <h4 style="color: #ff8e6e; text-transform: capitalize"><b>Tutor:</b> {{ $course->tutor_name  }}</h4>
                <p class="pt-4">{{ $course->short_description }}</p>

                @if ($course->status == 'active')
                <a href="{{ route('course.registration',[$course->course_slug]) }}" class="btn btn-custom mt-5">Register & Enroll</a>
                <a href="{{ route('login.course.enroll',[$course->course_slug]) }}" class="btn btn-custom mt-5">Login & Enroll</a>
                @endif
                

           </div>
       </div>

      </div>
    </section>
    <!-- event section end here -->
</div>
    
@endsection    