@extends('frontend.layout.master')
@section('title','Index')

@section('content')


      <!--  banner start here -->
      <section class="banner demo">
        
        <!-- navbar start -->
        @include('frontend.layout.navigation')
        <!-- navbar end -->
        
        <div class="container animate">
            <div class="row hg align-items-center">
                <div class="col-md-10 m-auto banner-content wow fadeInUp text-center">
                    <h2>octophin</h2>
                    <h1>Working towards an Ocean-Aware Planet</h1>
                    <a href="{{ route('front.content') }}" class="btn btn-custom">Know The Ocean</a>
                    <a href="{{ route('front.membership') }}" class="btn btn-custom">Join Us</a>
                </div>
            </div>
        </div>


      </section>
    </div>
<!-- banner end here -->


<!-- event section star here -->
@includeIf('frontend.pages.components.home.event')
<!-- event section end here -->



<!-- who we are part start here -->
@includeIf('frontend.pages.components.home.who_we_are')
<!-- who we are part end here -->


<!-- gola section -->    
@includeIf('frontend.pages.components.home.goals_objective')
<!-- goals section end -->


<!-- what we do part start here -->
@includeIf('frontend.pages.components.home.what_we_do')
<!-- what we do part end here -->
    

<!-- facts part start -->
@includeIf('frontend.pages.components.home.facts')
<!-- facts part end -->

  
    
<!-- get invloved part start here -->
@includeIf('frontend.pages.components.home.get_involved')
<!-- get invloved part end here -->

  
<!-- social-media part part start here -->
@includeIf('frontend.pages.components.home.on_social_media')
<!-- social-media part end here -->


@endsection


