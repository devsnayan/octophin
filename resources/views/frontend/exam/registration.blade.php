<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Student Registration</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="{{ asset('frontend/timer/TimeCircles.css') }}" rel="stylesheet">

    <style>
        label{
            font-weight: bold;
        }
    </style>
</head>

<body>
<div class="container">
    <div class="row mt-5">
        <div class="col-md-10 col-lg-10 col-12 mb-5">

            <h2>Student Registration</h2><br><br>

            @if(session()->has('message'))
                <div class="alert alert-primary" role="alert">
                  {{ session()->get('message'). '. Login Here ' }} <a href="{{ route('login') }}">Login</a>
                </div>
            @endif

            <form action="{{ url('student/registration/store') }}" method="post">
                @csrf

                <div class="form-group">
                    <label>Student Name</label>
                    <input type="text" name="student_name" class="form-control">
                </div>

                <div class="form-group">
                    <label>Student Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror">
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="text" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror">
                    @error('phone_number')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <div class="form-group">
                    <label>Whats App Number</label>
                    <input type="text" name="whatsapp_number" class="form-control">
                </div>

                <div class="form-group">
                    <label>Gender</label><br>
                    <input type="radio" name="gender" value="male"> Male
                    <input type="radio" name="gender" value="female"> Female
                    <input type="radio" name="gender" value="prefer not to say"> Prefer Not to Say
                </div>

                <div class="form-group">
                    <label>Country</label>
                    <input type="text" name="country" class="form-control">
                </div>

                <div class="form-group">
                    <label>Nationality</label>
                    <input type="text" name="nationality" class="form-control">
                </div>

                <div class="form-group">
                    <label>Language</label>
                    <input type="text" name="language" class="form-control">
                </div>

                <div class="form-group">
                    <label>Can You Speak in English?</label><br>
                    <input type="radio" name="speak_in_english" value="yes"> Yes
                    <input type="radio" name="speak_in_english" value="no"> No
                </div>

                <div class="form-group">
                    <label>Designation</label><br>
                    <input type="radio" name="designation" value="student"> Student
                    <input type="radio" name="designation" value="job holder"> Job Holder
                    <input type="radio" name="designation" value="businessman"> Businessman
                    <input type="radio" name="designation" value="researcher"> Researcher
                </div>

                <div class="form-group">
                    <label>Institute</label>
                    <input type="text" name="institute" class="form-control">
                </div>

                <div class="form-group">
                    <label>Field of Expertise</label><br>
                    <input type="radio" name="field_of_expertise" value="marine science"> Marine Science
                    <input type="radio" name="field_of_expertise" value="oceanography"> Oceanography
                    <input type="radio" name="field_of_expertise" value="fisheries"> Fisheries
                    <input type="radio" name="field_of_expertise" value="other"> Other
                </div>

                <button type="submit" class="btn btn-success">Submit</button>

            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

</body>
</html>
