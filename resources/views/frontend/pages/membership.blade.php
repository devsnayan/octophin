@extends('frontend.layout.master')
@section('title','Membership')

@section('content')

@includeIf('frontend.layout.navigation')

<nav aria-label="breadcrumb" class="breadcrumb">
    <h2>Octophin Membership</h2>
</nav>

<!-- membership part start here -->
<section class="membership pt-5">
  <div class="container">
    <div class="row">
      <div class="col-md-8 wow fadeInUp m-auto member text-center">
        <h1>Octophin Membership</h1>
        <p>Your Octophin membership opens the door for you to network with like-minded professionals all over the world, working to advance marine science education.</p>
      </div>
    </div>
    <div class="row">
      <div class="col-md-6 wow fadeInUp text-right align">
        <a href="{{ route('register') }}" class="btn btn-who">join our community to educators</a>
      </div>
      <div class="col-md-6 wow fadeInUp">
        <a href="{{ route('login') }}" class="btn btn-who">Login into the Octophin Member portal</a>
      </div>
    </div>

    <div class="row py-5">
      <div class="col-md-5 wow fadeInUp">
        <div class="membership-img">
          <img src="{{ asset('frontend/layout/images/pexels-photo-776615.jpeg') }}" class="img-fluid" alt="">
        </div>
      </div>
      <div class="col-md-7">
        <div class="row wow fadeInUp">
          <div class="col-md-6 pupose">
            <h3>HISTORY</h3>
            <p>Octophin has a 40-year history and hosts inspiring annual conferences in different locations across North America.</p>
          </div>
          <div class="col-md-6 pupose">
            <h3>PURPOSE</h3>
            <p>We educate and inspire people to understand and value their relationship with the ocean and all watersheds, so that they can make informed choices about their behavior. </p>
          </div>
          <div class="col-md-6 pupose">
            <h3>COMMUNITY</h3>
            <p>We cherish the camaraderie among our members, building strong, lasting professional and personal relationships among colleagues who share common goals. Learn more about our community of educators in our Octophin membership infographic.</p>
          </div>
          <div class="col-md-6 pupose">
            <h3>CODE OF CONDUCT</h3>
            <p>Octophin has developed a Code of Conduct, which outlines core principles that encourage constructive discourse, respectful interactions, and the creation of a positive environment where our members and friends can promote and support ocean literacy and making known the world of water, both fresh and salt.</p>
          </div>
        </div>
      </div>
    </div>
    <div class="line">
      <span></span>
    </div>
  </div>
</section>
<!-- membership part end here -->

<!-- benifits section start here -->
<section class="benifits ">
  <div class="container">
    <div class="row">
      <div class="col-md-6 wow fadeInUp">
        <h1>Membership Benefits</h1>
        <p>Membership in Octophin provides the following additional benefits:</p>
        <ul>
          <li>Opportunity to apply for scholarships to attend the annual conference</li>
          <li>Opportunity to apply for scholarships to attend the annual conference</li>
          <li>Opportunity to apply for scholarships to attend the annual conference</li>
          <li>Opportunity to apply for scholarships to attend the annual conference</li>
          <li>Opportunity to apply for scholarships to attend the annual conference</li>
          <li>Opportunity to apply for scholarships to attend the annual conference</li>
        </ul>
      </div>
      <div class="col-md-6 wow fadeInUp">
        <img src="{{ asset('frontend/layout/images/japanese-umbrellas-636870_1920.jpg') }}" class="img-fluid" alt="">
      </div>
    </div>
  </div>
</section>
<!-- benifits section end here -->

<!-- price table start here -->
<section class="price-table py-5 mb-5">
    <div class="container">
  <div class="row">
    <div class="col-md-12 wow fadeInUp py-4 text-center benifits m-auto ">
      <h1>Membership Levels - Individuals</h1>
    </div>
  </div>


  <div class="row no-gutters">

    @forelse ($plans as $plan)
      <div class="col-md-6 wow fadeInUp col-lg-3 col-sm-6">
        <div class="pricingTable">
            <h3 class="title">{{ $plan->price_table }}</h3>
            <div class="price-value">
                <span class="currency">{{ $plan->currency }}</span>
                <span class="amount">{{ $plan->price }}</span>
                <span class="month">/{{ 
                  ($plan->duration == '15' ? 'Fifteen Days' : ($plan->duration == '30' ? 'One Month' : ($plan->duration == '91' ? 'Three Months' : ($plan->duration == '182' ? 'Six Months' : ($plan->duration == '365' ? 'One Year': ($plan->duration == '730' ? 'Two Year' : $plan->duration.' ForceInsert')))))) 
               }}</span>
            </div>
            <ul class="pricing-content">
                <li>{{ $plan->fecilities }}</li>
            </ul>
            <a href="{{ route('register') }}" class="pricingTable-signup">Sign up</a>
        </div>
    </div>
    @empty
    <div class="col-12 wow fadeInUp">
      <p class="text-center text-danger">No Plan Available</p>
    </div>
    @endforelse
  </div>
</div>
</section>


@endsection