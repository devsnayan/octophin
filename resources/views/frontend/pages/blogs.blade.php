@extends('frontend.layout.master')
@section('title','Blogs')

@section('content')



<style>
    .magazines .events .magazine_link{
        text-decoration: none;
    }
</style>

  @includeIf('frontend.layout.navigation')


<nav aria-label="breadcrumb" class="breadcrumb">
    <h2>All Blogs</h2>
</nav>

<div class="sub-section ssm-section" >
    <section class="upcoming_event py-5">
      <div class="container">
        <div class="row">

            @forelse($blogs as $blog)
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
            @empty
                <div class="col-md-12 py-3 facts text-center events animate">
                    <h1>No Blogs Published Yet....</h1>
                </div>
            @endforelse

        </div>
      </div>
    </section>
    <!-- event section end here -->
</div>


@endsection