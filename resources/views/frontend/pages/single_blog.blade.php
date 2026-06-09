@extends('frontend.layout.master')
@section('title',$blog->blog_title)

@section('content')

  @includeIf('frontend.layout.navigation')

  <nav aria-label="breadcrumb" class="breadcrumb" style="background-image: url('{{ $blog->cover_image }}');">
    <h2>Blog Details</h2>
</nav>


<div class="sub-section ssm-section" >
    <section class="upcoming_event ">
      <div class="container py-3">
       <div class="row">
           {{-- <div class="content-imag col-md-6 m-auto">
            </div> --}}

           <div class="col-md-6"></div>

           <div class="col-md-10 content text-center m-auto">
               <h1>{{ $blog->blog_title }}</h1>

               <div class="text-light my-3">
                   <strong>Writer: <span style="color: #f26522">{{ $blog->user->name }}</span></strong> <br>
                   <strong>Published On: <span style="color: #f26522">{{ Carbon\Carbon::make($blog->updated_at)->format('d M, y') }}</span></strong>
               </div>

                <p class="pt-4">{{ $blog->blog_content }}</p>

                
           </div>
       </div>

      </div>
    </section>
    <!-- event section end here -->
</div>


{{--  <section class="comment">
  <div class="container">
      <div class="row mt-5" >
        <div class="col-md-12 wow fadeInUp heading">
          <h1>Comment</h1>
        </div>
    </div>
    <div class="row">
      <div class="col-md-8">
        <form action="">
          <div class="row py-5">
            <div class="col-md-6 m-auto">
                <div class="form-group">
                    <input type="text" placeholder="Your Name" class="form-control">
                </div>
            </div>
            <div class="col-md-6 m-auto">
              <div class="form-group">
                  <input type="email" placeholder="Your Email" class="form-control">
              </div>
            </div>
            <div class="col-md-12 m-auto">
              <div class="form-group">
               <textarea name="" id="" placeholder="Comment" class="form-control" cols="30" rows="10"></textarea>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <input type="submit" value="Comment">
          </div>
          </div>
        </div>
      </form>
      </div>
    </div>

  </div>
</section>  --}}



{{--  <section class="recent-comment">
  <div class="container">
    <div class="row">
		<div class="col-md-12 col-lg-8 py-5">
        
      <!-- Fluid width widget -->        
      <div class="panel panel-default">
        <h3 class="panel-title">Receive Comments</h3>
        <div class="panel-body">
            <ul class="media-list">
                <li class="media">
                    <div class="media-body">
                        <h4 class="media-heading">
                            Mauris Eu
                            <br>
                            <small>
                                Commented:
                            </small>
                        </h4>
                        <p>
                            Vivamus pulvinar mauris eu placerat blandit. In euismod tellus vel ex vestibulum Vivamus pulvinar mauris eu placerat blandit. In euismod tellus vel ex vestibulum congue...
                        </p>
                    </div>
                </li>
                <li class="media">
                    <div class="media-body">
                        <h4 class="media-heading">
                            Aenean Consect
                            <br>
                            <small>
                                commented on <a href="#">Post Title</a>
                            </small>
                        </h4>
                        <p>
                            Curabitur vel malesuada tortor, sit amet ultricies mauris. Aenean consectetur ultricies luctus.
                        </p>
                    </div>
                </li>
                <li class="media">
                    <div class="media-body">
                        <h4 class="media-heading">
                            Praesent Tinci
                            <br>
                            <small>
                                commented on <a href="#">Post Title</a>
                            </small>
                        </h4>
                        <p>
                            Sed convallis dignissim magna et dignissim. Praesent tincidunt sapien eu gravida dignissim.
                        </p>
                    </div>
                </li>
            </ul>
            <a href="#" class="btn btn-default btn-block">More Comments »</a>
        </div>
      </div>
            <!-- End fluid width widget --> 
            
		</div>
	</div>
</div>
</section>  --}}
@endsection  