@extends('frontend.layout.master')
@section('title','Event Registration')

@section('content')
@includeIf('frontend.layout.navigation')

<style>
      label{
            color: #fff;
      }

      input{
            color: #fff;
      }
</style>

<nav aria-label="breadcrumb" class="breadcrumb">
    <h2>Event Registration</h2>
</nav>


  <div class="container">
    <div class="row">
      <div class="col-md-8 col-12 py-5 m-auto">
            @if(session()->has('success'))
                  <div class="alert alert-success" role="alert">
                        {{ session()->get('success') }}
                  </div> 
            @endif

            @if ($errors->any())
                  <div class="alert alert-danger">
                        <div>
                              @foreach ($errors->all() as $error)
                              <p>{{ $error }}</p>
                              @endforeach
                        </div>
                  </div>
            @endif

            <div class="form-group">
            <label style="color: #FF8E6E">All Fields Are Required *</label>
            </div>

            <form action="{{ route('store.event.register',[$slug]) }}" method="post" enctype="multipart/form-data">
                  @csrf
                  <div class="form-group">
                        <label for="exampleInputName">Full Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}">
                  </div>
                  
                  <div class="form-group">
                        <label for="exampleInputEmail1">Email address</label>
                        <input type="email" class="form-control" name="email" value="{{ old('email') }}">
                  </div>

                  <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="text" class="form-control" name="phone_number" value="{{ old('phone_number') }}" id="phone">
                  </div>

                  <div class="form-group">
                        <label for="phone">Gender</label><br>
                        <label for="male">
                              <input type="radio" name="gender" value="male" {{ (old('gender') == 'male') ? 'checked' : "" }}> Male
                        </label>
                        <label for="female">
                              <input type="radio" name="gender" value="female" {{ (old('gender') == 'female') ? 'checked' : "" }}> Female
                        </label>
                  </div>

                  <div class="form-group">
                        <label for="">Country:</label>
                        <input type="text" name="country" class="form-control" value="{{ old('country') }}">
                  </div>

                  <div class="form-group">
                        <label for="">Designation:</label><br>
                        <label for="student">
                              <input type="radio" name="designation" {{ old('designation')=="student" ? 'checked' : '' }} value="student"> Student
                        </label>
                        <label for="job-holder">
                              <input type="radio" name="designation" {{ old('designation')=="job holder" ? 'checked' : '' }} value="job holder"> Job Holder
                        </label>
                        <label for="businessman">
                              <input type="radio" name="designation" {{ old('designation')=="businessman" ? 'checked' : '' }} value="businessman"> Businessman
                        </label>
                        <label for="researcher">
                              <input type="radio" name="designation" {{ old('designation')=="researcher" ? 'checked' : '' }} value="researcher"> Researcher
                        </label>   
                  </div>

                  <div class="form-group">
                        <label for="">Institute:</label>
                        <input type="text" name="institute" class="form-control" value="{{ old('institute') }}">
                  </div>

                  <div class="form-group">
                        <label for="">Field of Eexpertise:</label><br>
                        <label for="marine-science">
                              <input type="radio" name="field_of_expertise" {{ old('field_of_expertise')=="marine science" ? 'checked' : '' }} value="marine science"> Marine Science
                        </label> 
                        <label for="oceanography">
                              <input type="radio" name="field_of_expertise" {{ old('field_of_expertise')=="oceanography" ? 'checked' : '' }} value="oceanography"> Oceanography
                        </label> 
                        <label for="fisheries">
                              <input type="radio" name="field_of_expertise" {{ old('field_of_expertise')=="fisheries" ? 'checked' : '' }} value="fisheries"> Fisheries
                        </label> 
                        <label for="other">
                              <input type="radio" name="field_of_expertise" {{ old('field_of_expertise')=="other" ? 'checked' : '' }} value="other"> Other
                        </label>
                  </div>

                  <div class="form-group">
                        <label for="">Photo:</label>
                        <input type="file" name="photo" class="form-control">
                  </div>

                  <button type="submit" class="btn btn-involved">Submit</button>
            </form>
      </div>
    </div>
  </div>


@endsection
