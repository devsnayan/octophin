@extends('frontend.layout.master')
@section('title','Course Registration')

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
    <h2>Registration For <span class="text-capitalize">{{ $title }}</span></h2>

</nav>


  <div class="container">
    <div class="row">
      <div class="col-md-10 col-12 py-5 m-auto">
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

            <form action="{{ route('new_student.course.enrolled') }}" method="post">
                  @csrf
                  <input type="hidden" name="course" value="{{ $slug }}">
                  <div class="form-group">
                      <label>Student Name</label>
                      <input type="text" name="student_name" class="form-control" value="{{ old('student_name') }}">
                  </div>
  
                  <div class="form-group">
                      <label>Student Email</label>
                      <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"  value="{{ old('email') }}">
                      @error('email')
                          <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                          </span>
                      @enderror
                  </div>
  
                  <div class="form-group">
                      <label>Mobile Number</label>
                      <input type="text" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror" value="{{ old('phone_number') }}">
                      @error('phone_number')
                      <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                      </span>
                      @enderror
                  </div>
  
                  <div class="form-group">
                      <label>Password</label>
                      <input type="password" name="password" class="form-control" value="{{ old('new-password') }}">
                  </div>

                  <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
  
                  <div class="form-group">
                      <label>Whats App Number</label>
                      <input type="text" name="whatsapp_number" class="form-control" value="{{ old('whatsapp_number') }}">
                  </div>
  
                  <div class="form-group">
                      <label>Gender</label><br>
                      <label for="male">
                        <input type="radio" name="gender" value="male" {{ (old('gender') == 'male') ? 'checked' : "" }}> Male
                      </label>
                      <label for="">
                        <input type="radio" name="gender" value="female" {{ (old('gender') == 'female') ? 'checked' : "" }}> Female
                      </label>
                      <label for="">
                        <input type="radio" name="gender" value="prefer not to say" {{ (old('gender') == 'prefer not to say') ? 'checked' : "" }}> Prefer Not to Say
                      </label>
                  </div>
  
                  <div class="form-group">
                      <label>Country</label>
                      <input type="text" name="country" class="form-control" value="{{ old('country') }}">
                  </div>
  
                  <div class="form-group">
                      <label>Nationality</label>
                      <input type="text" name="nationality" class="form-control" value="{{ old('nationality') }}">
                  </div>
  
                  <div class="form-group">
                      <label>Language</label>
                      <input type="text" name="language" class="form-control" value="{{ old('language') }}">
                  </div>

  
                  <div class="form-group">
                      <label>Designation</label><br>
                      <label for="">
                        <input type="radio" name="designation" value="student" {{ (old('designation') == 'student') ? 'checked' : "" }}> Student
                      </label>
                     <label for="">
                        <input type="radio" name="designation" value="job holder" {{ (old('designation') == 'job holder') ? 'checked' : "" }}> Job Holder
                     </label>
                      <label for="">
                        <input type="radio" name="designation" value="businessman" {{ (old('designation') == 'businessman') ? 'checked' : "" }}> Businessman
                      </label>
                      <label for="">
                        <input type="radio" name="designation" value="researcher" {{ (old('designation') == 'researcher') ? 'checked' : "" }}> Researcher
                      </label>
                      
                  </div>
  
                  <div class="form-group">
                      <label>Institute</label>
                      <input type="text" name="institute" class="form-control" value="{{ old('institute') }}">
                  </div>
  
                  <div class="form-group">
                      <label>Field of Expertise</label><br>
                      <label for="">
                        <input type="radio" name="field_of_expertise" value="marine science" {{ (old('field_of_expertise') == 'marine science') ? 'checked' : "" }}> Marine Science
                      </label>
                      <label for="">
                        <input type="radio" name="field_of_expertise" value="oceanography" {{ (old('field_of_expertise') == 'oceanography') ? 'checked' : "" }}> Oceanography
                      </label>
                      <label for="">
                        <input type="radio" name="field_of_expertise" value="fisheries" {{ (old('field_of_expertise') == 'fisheries') ? 'checked' : "" }}> Fisheries
                      </label>
                      <label for="">
                        <input type="radio" name="field_of_expertise" value="other" {{ (old('field_of_expertise') == 'other') ? 'checked' : "" }}> Other
                      </label>
                  </div>
  
                  <button type="submit" class="btn btn-success">Submit</button>
  
              </form>
      </div>
    </div>
  </div>


@endsection
