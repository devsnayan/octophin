@extends('frontend.layout.master')
@section('title',$gallery[0]->poster->poster_title)

@section('content')

@includeIf('frontend.layout.navigation')

<nav aria-label="breadcrumb" class="breadcrumb">
    <h2>{{ $gallery[0]->poster->poster_title }}</h2>
</nav>


<div class="sub-section ssm-section">
    <section class="social-media py-5">
        <div class="container">
            <div class="row">

                <div class="col-md-8 wow fadeInUp">
                    <div class="row rows">
        
                      <div class="column parent-container">
                        @foreach ($gallery as $image)
                            <a href="{{ $image->poster_image }}"><img src="{{ $image->poster_image }}"  alt="{{ $image->poster->poster_title }}"></a>
                        @endforeach
                      </div>

                  </div>
                </div>


            </div>
        </div>
    </section>
</div>



        {{--  <div class="col-12">
            <div class="row rows">
            <div class="column parent-container">
                
                    @foreach ($gallery as $image)
                    <a href="{{ $image->poster_image }}"><img src="{{ $image->poster_image }}"  alt="{{ $image->poster->poster_title }}"></a>
                    @endforeach
                </div>
                
                
              </div>
        </div>
    </div>
</div>  --}}


@endsection