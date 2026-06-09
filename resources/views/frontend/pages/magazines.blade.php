@extends('frontend.layout.master')
@section('title','Magazines')

@section('content')

<style>
    .magazines .events .magazine_link{
        text-decoration: none;
    }
</style>

  @includeIf('frontend.layout.navigation')

<!-- Magazine breadcumb part start here -->
<nav aria-label="breadcrumb" class="breadcrumb">
    <h2>{{ __('magazines.all_mags') }}</h2>
</nav>
<!-- Magazine breadcumb part end here -->

<div class="sub-section ssm-section" >
    <section class="upcoming_event py-5">
      <div class="container">
        <div class="row">

            @forelse($magazines as $magazine)
                <div class="col-md-4 col-sm-6 py-3 wow fadeInUp events animate">
                    <div class="card" style="width: 18rem;">
                        <div class="event_img">
                            <img src="{{ $magazine->cover_image }}" class="card-img-top img-fluid w-100" alt="{{ $magazine->magazine_title }}">
                        </div>
            
                        <div class="card-body">
                            <h1 class="card-title">{{ __('magazines.'.$magazine->magazine_slug.'_title') }}</h1>
                            <a href="{{ url("magazine/".$magazine->magazine_slug) }}" class="magazine_link"><span>{{ __('magazines.see_more') }}</span></a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-md-12 py-3 facts text-center events animate">
                    <h1>{{ __('magazines.no_mag') }}</h1>
                </div>
            @endforelse

        </div>
      </div>
    </section>
    <!-- event section end here -->
</div>



@endsection