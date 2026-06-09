@extends('frontend.layout.master')
@section('title','Free Member Registration')

@section('content')
@includeIf('frontend.layout.navigation')
<nav aria-label="breadcrumb" class="breadcrumb">
    <h2>Sign Up</h2>
</nav>
<section id="tabs">
  <div class="container">
    <div class="row">
      <div class="col-sm-10 m-auto text-center">
        <h6 class="section-title h1">Choose your level of participation in Octophin</h6>
      </div>
    </div>
    <div class="row">
      <div class="col-12 ">
        <nav>
          <div class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
            <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab" href="#professional" role="tab" aria-controls="nav-home" aria-selected="true">Professional</a>
            <a class="nav-item nav-link" id="nav-profile-tab" data-toggle="tab" href="#emerging" role="tab" aria-controls="nav-profile" aria-selected="false">Emerging Professional</a>
            <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#retired" role="tab" aria-controls="nav-contact" aria-selected="false">Retired Professional</a>
            <a class="nav-item nav-link" id="nav-about-tab" data-toggle="tab" href="#life" role="tab" aria-controls="nav-about" aria-selected="false">Life</a>
            <a class="nav-item nav-link" id="nav-about-tab" data-toggle="tab" href="#student" role="tab" aria-controls="nav-about" aria-selected="false">Student</a>
            <a class="nav-item nav-link" id="nav-about-tab" data-toggle="tab" href="#large" role="tab" aria-controls="nav-about" aria-selected="false">Corporate - large</a>
            <a class="nav-item nav-link" id="nav-about-tab" data-toggle="tab" href="#small" role="tab" aria-controls="nav-about" aria-selected="false">Corporate - small</a>
            <a class="nav-item nav-link" id="nav-about-tab" data-toggle="tab" href="#non-profite" role="tab" aria-controls="nav-about" aria-selected="false">Non-profit/government</a>
          </div>
        </nav>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <div class="tab-content py-3 px-3 px-sm-0" id="nav-tabContent">
          <div class="tab-pane fade show active" id="professional" role="tabpanel" aria-labelledby="nav-home-tab">
            <form action="{{ route('register') }}" method="post">
                @csrf
                <label style="color: #FF8E6E; font-weight: bold">You Are Registering As Professional User</label><br>
                <input type="hidden" name="role" value="user">
                <input type="hidden" name="user_type" value="professional">

                <div class="form-group">
                    <label for="exampleInputName">Full Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    
                  </div>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Email address</label>
                    <input type="email" class="form-control" name="email" value="{{ old('email') }}" id="exampleInputEmail1" required>
                  </div>
                  <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" class="form-control" name="phone_number" value="{{ old('phone_number') }}" required>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputPassword1">Password</label>
                    <input type="password" name="password" class="form-control" id="exampleInputPassword1" required>
                  </div>
    
                  <div class="form-group">
                    <label for="exampleInputPasswordConfirm">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" id="exampleInputPasswordConfirm" required>
                  </div>
              <button type="submit" class="btn btn-involved">Submit</button>
            </form>
          </div>

          <div class="tab-pane fade" id="emerging" role="tabpanel" aria-labelledby="nav-profile-tab">
            <form action="{{ route('register') }}" method="post">
                @csrf
                <label style="color: #FF8E6E; font-weight: bold">You Are Registering As Emerging Professional User</label><br>
                <input type="hidden" name="role" value="user">
                <input type="hidden" name="user_type" value="emerging-professional">
                
                <div class="form-group">
                  <label for="exampleInputName">Full Name</label>
                  <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                  
                </div>
                <div class="form-group">
                  <label for="exampleInputEmail1">Email address</label>
                  <input type="email" class="form-control" name="email" value="{{ old('email') }}" id="exampleInputEmail1" required>
                </div>
                <div class="form-group">
                  <label for="phone">Phone Number</label>
                  <input type="text" class="form-control" name="phone_number" value="{{ old('phone_number') }}" required>
                </div>
                  <div class="form-group">
                    <label for="exampleInputPassword1">Password</label>
                    <input type="password" name="password" class="form-control" id="exampleInputPassword1" required>
                  </div>
    
                  <div class="form-group">
                    <label for="exampleInputPasswordConfirm">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" id="exampleInputPasswordConfirm" required>
                  </div>
              <button type="submit" class="btn btn-involved">Submit</button>
            </form>
          </div>

          <div class="tab-pane fade" id="life" role="tabpanel" aria-labelledby="nav-contact-tab">
            <form action="{{ route('register') }}" method="post">
                @csrf
                <label style="color: #FF8E6E; font-weight: bold">You Are Registering As Life User</label><br>
                <input type="hidden" name="role" value="user">
                <input type="hidden" name="user_type" value="life">
                
                <div class="form-group">
                  <label for="exampleInputName">Full Name</label>
                  <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                  
                </div>
                <div class="form-group">
                  <label for="exampleInputEmail1">Email address</label>
                  <input type="email" class="form-control" name="email" value="{{ old('email') }}" id="exampleInputEmail1" required>
                </div>
                <div class="form-group">
                  <label for="phone">Phone Number</label>
                  <input type="text" class="form-control" name="phone_number" value="{{ old('phone_number') }}" required>
                </div>
                  <div class="form-group">
                    <label for="exampleInputPassword1">Password</label>
                    <input type="password" name="password" class="form-control" id="exampleInputPassword1" required>
                  </div>
    
                  <div class="form-group">
                    <label for="exampleInputPasswordConfirm">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" id="exampleInputPasswordConfirm" required>
                  </div>
              <button type="submit" class="btn btn-involved">Submit</button>
            </form>
          </div>

          <div class="tab-pane fade" id="large" role="tabpanel" aria-labelledby="nav-about-tab">
            <form action="{{ route('register') }}" method="post">
                @csrf
                <label style="color: #FF8E6E; font-weight: bold">You Are Registering As Corporate (Large) User</label><br>
                <input type="hidden" name="role" value="user">
                <input type="hidden" name="user_type" value="corporate-large">
                
                <div class="form-group">
                  <label for="exampleInputName">Full Name</label>
                  <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                  
                </div>
                <div class="form-group">
                  <label for="exampleInputEmail1">Email address</label>
                  <input type="email" class="form-control" name="email" value="{{ old('email') }}" id="exampleInputEmail1" required>
                </div>
                <div class="form-group">
                  <label for="phone">Phone Number</label>
                  <input type="text" class="form-control" name="phone_number" value="{{ old('phone_number') }}" required>
                </div>
                  <div class="form-group">
                    <label for="exampleInputPassword1">Password</label>
                    <input type="password" name="password" class="form-control" id="exampleInputPassword1" required>
                  </div>
    
                  <div class="form-group">
                    <label for="exampleInputPasswordConfirm">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" id="exampleInputPasswordConfirm" required>
                  </div>
              <button type="submit" class="btn btn-involved">Submit</button>
            </form>
          </div>

          <div class="tab-pane fade" id="small" role="tabpanel" aria-labelledby="nav-about-tab">
            <form action="{{ route('register') }}" method="post">
                @csrf
                <label style="color: #FF8E6E; font-weight: bold">You Are Registering As Corporate (Small) User</label><br>
                <input type="hidden" name="role" value="user">
                <input type="hidden" name="user_type" value="corporate-small">
                
                <div class="form-group">
                  <label for="exampleInputName">Full Name</label>
                  <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                  
                </div>
                <div class="form-group">
                  <label for="exampleInputEmail1">Email address</label>
                  <input type="email" class="form-control" name="email" value="{{ old('email') }}" id="exampleInputEmail1" required>
                </div>
                <div class="form-group">
                  <label for="phone">Phone Number</label>
                  <input type="text" class="form-control" name="phone_number" value="{{ old('phone_number') }}" required>
                </div>
                  <div class="form-group">
                    <label for="exampleInputPassword1">Password</label>
                    <input type="password" name="password" class="form-control" id="exampleInputPassword1" required>
                  </div>
    
                  <div class="form-group">
                    <label for="exampleInputPasswordConfirm">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" id="exampleInputPasswordConfirm" required>
                  </div>
              <button type="submit" class="btn btn-involved">Submit</button>
            </form>
          </div>

          <div class="tab-pane fade" id="non-profite" role="tabpanel" aria-labelledby="nav-about-tab">
            <form action="{{ route('register') }}" method="post">
                @csrf
                <label style="color: #FF8E6E; font-weight: bold">You Are Registering As Non Profit User</label><br>
                <input type="hidden" name="role" value="user">
                <input type="hidden" name="user_type" value="non-profit">
                
                <div class="form-group">
                  <label for="exampleInputName">Full Name</label>
                  <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                  
                </div>
                <div class="form-group">
                  <label for="exampleInputEmail1">Email address</label>
                  <input type="email" class="form-control" name="email" value="{{ old('email') }}" id="exampleInputEmail1" required>
                </div>
                <div class="form-group">
                  <label for="phone">Phone Number</label>
                  <input type="text" class="form-control" name="phone_number" value="{{ old('phone_number') }}" required>
                </div>
                  <div class="form-group">
                    <label for="exampleInputPassword1">Password</label>
                    <input type="password" name="password" class="form-control" id="exampleInputPassword1" required>
                  </div>
    
                  <div class="form-group">
                    <label for="exampleInputPasswordConfirm">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" id="exampleInputPasswordConfirm" required>
                  </div>
              <button type="submit" class="btn btn-involved">Submit</button>
            </form>
          </div>

          <div class="tab-pane fade" id="retired" role="tabpanel" aria-labelledby="nav-about-tab">
            <form action="{{ route('register') }}" method="post">
                @csrf
                <label style="color: #FF8E6E; font-weight: bold">You Are Registering As Retired Professional User</label><br>
                <input type="hidden" name="role" value="user">
                <input type="hidden" name="user_type" value="retired-professional">

                <div class="form-group">
                  <label for="exampleInputName">Full Name</label>
                  <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                  
                </div>
                <div class="form-group">
                  <label for="exampleInputEmail1">Email address</label>
                  <input type="email" class="form-control" name="email" value="{{ old('email') }}" id="exampleInputEmail1" required>
                </div>
                <div class="form-group">
                  <label for="phone">Phone Number</label>
                  <input type="text" class="form-control" name="phone_number" value="{{ old('phone_number') }}" required>
                </div>
                  <div class="form-group">
                    <label for="exampleInputPassword1">Password</label>
                    <input type="password" name="password" class="form-control" id="exampleInputPassword1" required>
                  </div>
    
                  <div class="form-group">
                    <label for="exampleInputPasswordConfirm">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" id="exampleInputPasswordConfirm" required>
                  </div>
              <button type="submit" class="btn btn-involved">Submit</button>
            </form>
          </div>

          <div class="tab-pane fade" id="student" role="tabpanel" aria-labelledby="nav-about-tab">
            <form action="{{ route('register') }}" method="post">
                @csrf
                <label style="color: #FF8E6E; font-weight: bold">You Are Registering As Student</label><br>
                <input type="hidden" name="role" value="user">
                <input type="hidden" name="user_type" value="student">
                <div class="form-group">
                  <label for="exampleInputName">Full Name</label>
                  <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                  
                </div>
                <div class="form-group">
                  <label for="exampleInputEmail1">Email address</label>
                  <input type="email" class="form-control" name="email" value="{{ old('email') }}" id="exampleInputEmail1" required>
                </div>
                <div class="form-group">
                  <label for="phone">Phone Number</label>
                  <input type="text" class="form-control" name="phone_number" value="{{ old('phone_number') }}" required>
                </div>
              <div class="form-group">
                <label for="exampleInputPassword1">Password</label>
                <input type="password" name="password" class="form-control" id="exampleInputPassword1" required>
              </div>

              <div class="form-group">
                <label for="exampleInputPasswordConfirm">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" id="exampleInputPasswordConfirm" required>
              </div>

              <button type="submit" class="btn btn-involved">Submit</button>
            </form>
          </div>
        </div>
      
      </div>
    </div>
  </div>
</section>


@endsection
