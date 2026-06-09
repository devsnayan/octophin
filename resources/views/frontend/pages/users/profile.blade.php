@extends('frontend.layout.master')
@section('title','User Dashboard')

@section('content')

@includeIf('frontend.layout.navigation')


<style>
    .user_dashboard .left_bar ul{
        list-style: none;
        padding-left: 0;
    }

    .user_dashboard .left_bar ul li{
        border-bottom: 1px solid #fff;
    }

    .user_dashboard .left_bar ul li:first-child{
        background-color: #F26421;
        font-size: 1.4rem;
        font-weight: 600;
        margin-bottom: 20px;
        border-top-left-radius: 20px;
        border-top-right-radius: 20px;
        border-bottom: none;
    }

    .user_dashboard .left_bar ul li a{
        text-decoration: none;
        font-size: 1rem;
        color: #fff; 
        font-weight: 500;
        transition: all 0.2s ease-in-out;
    }

    .user_dashboard .left_bar ul li a:hover{
        padding-left: 20px;
        color: #F26421; 
        transition: all 0.4s ease-in-out;
    }

    .user_dashboard .dashboard_card{
        width: 100%;
        text-align: center;
        background-color: #FFFFCC;
        padding: 30px 10px;
        border-radius: 10px;
    }

    .user_dashboard .dashboard_card a{
        text-decoration: none;
        color: #333;
        font-size: 2rem;
        transition: all 0.2s ease-in-out;
    }

    .user_dashboard .dashboard_card a:hover{
        color: #F26421;
        transition: all 0.4s ease-in-out;
    }

    .user_dashboard form .form-group, .user_dashboard form .form-group label, .user_dashboard form .form-group input{
        color: #fff;
    }

    .user_dashboard form button{
        background-color: #F26421;
        color: #fff;
        font-weight: 600;
        transition: 0.3s all ease-in-out;
    }

    .user_dashboard form button:hover{
        background-color: #fff;
        color: #F26421;
        transition: 0.3s all ease-in-out;
    }

</style>

<nav aria-label="breadcrumb" class="breadcrumb">
    <h2>User Dashboard</h2>
</nav>


<div class="container my-5">
    <div class="user_dashboard">
        <div class="row">
            <div class="col-md-4 col-8">
                @includeIf('frontend.pages.components.user.leftbar')
            </div>

            <div class="col-md-1"></div>

            <div class="col-md-7 col-12">
                <h4 class="my-3 text-light">User Information</h4>                
                
                @if(session()->has('success'))
                    <div class="alert alert-success my-3" role="alert">
                        {{ session()->get('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger my-3">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('profile.update') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label for="">Father Name:</label>
                        <input type="text" class="form-control" name="father_name" value="{{ $data->father_name }}">
                    </div>

                    <div class="form-group">
                        <label for="">Mother Name:</label>
                        <input type="text" class="form-control" name="mother_name" value="{{ $data->mother_name }}">
                    </div>

                    <div class="form-group">
                        <label for="">Gender:</label><br>
                        <input type="radio" name="gender" value="male" @if($data->gender == "male") checked @endif> Male
                        <input type="radio" name="gender" value="female" @if($data->gender == "female") checked @endif> Female
                    </div>

                    <div class="form-group">
                        <label for="">Date of Birth:</label>
                        <input type="date" class="form-control" name="date_of_birth" value="{{ $data->date_of_birth }}">
                    </div>

                    <div class="form-group">
                        <label for="">Present Address:</label>
                        <textarea name="present_address" class="form-control">{{ $data->present_address }}</textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="">Permanent Address:</label>
                        <textarea name="permanent_address" class="form-control">{{ $data->permanent_address }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="">Country:</label>
                        <input type="text" name="country" class="form-control" value="{{ $data->country }}">
                    </div>

                    <div class="form-group">
                        <label for="">NID Number:</label>
                        <input type="text" name="nid_number" class="form-control" value="{{ $data->nid_number }}">
                    </div>

                    <div class="form-group">
                        <label for="">Passport Number:</label>
                        <input type="text" name="pid_number" class="form-control" value="{{ $data->pid_number }}">
                    </div>

                    <div class="form-group">
                        <label for="">Nationality:</label>
                        <input type="text" name="nationality" class="form-control" value="{{ $data->nationality }}">
                    </div>

                    <div class="form-group">
                        <label for="">Language:</label>
                        <input type="text" name="language" class="form-control" value="{{ $data->language }}">
                    </div>

                    <div class="form-group">
                        <label for="">Religion:</label>
                        <input type="text" name="religion" class="form-control" value="{{ $data->religion }}">
                    </div>

                    <div class="form-group">
                        <label for="">Blood Group:</label>
                        <select name="blood_group" class="form-control">
                            <option value="a+" @if($data->blood_group == 'a+') selected @endif>A+</option>
                            <option value="a-" @if($data->blood_group == 'a-') selected @endif>A-</option>
                            <option value="b+" @if($data->blood_group == 'b+') selected @endif>B+</option>
                            <option value="b-" @if($data->blood_group == 'b-') selected @endif>B-</option>
                            <option value="ab+" @if($data->blood_group == 'ab+') selected @endif>AB+</option>
                            <option value="ab-" @if($data->blood_group == 'ab-') selected @endif>AB-</option>
                            <option value="o+" @if($data->blood_group == 'o+') selected @endif>O+</option>
                            <option value="o-" @if($data->blood_group == 'o-') selected @endif>O-</option>
                        </select>    
                    </div>

                    <div class="form-group">
                        <label for="">Designation:</label><br>
                        <input type="radio" name="designation" value="student" @if($data->designation == "student") checked @endif> Student
                        <input type="radio" name="designation" value="job-holder" @if($data->designation == "job-holder") checked @endif> Job Holder
                        <input type="radio" name="designation" value="businessman" @if($data->designation == "businessman") checked @endif> Businessman
                        <input type="radio" name="designation" value="researcher" @if($data->designation == "researcher") checked @endif> Researcher
                    </div>

                    <div class="form-group">
                        <label for="">Institute:</label>
                        <input type="text" name="institute" class="form-control" value="{{ $data->institute }}">
                    </div>

                    <div class="form-group">
                        <label for="">Field of Eexpertise:</label><br>
                        <input type="radio" name="field_of_expertise" value="marine-science" @if($data->field_of_expertise == 'marine-science') checked @endif> Marine Science
                        <input type="radio" name="field_of_expertise" value="oceanography" @if($data->field_of_expertise == 'oceanography') checked @endif> Oceanography
                        <input type="radio" name="field_of_expertise" value="fisheries" @if($data->field_of_expertise == 'fisheries') checked @endif> Fisheries
                        <input type="radio" name="field_of_expertise" value="other" @if($data->field_of_expertise == 'other') checked @endif> Other
                    </div>

                    <div class="form-group">
                        <label for="">Whats App Number:</label>
                        <input type="text" name="whats_app_number" class="form-control" value="{{ $data->whats_app_number }}">
                    </div>

                    <div class="form-group">
                        <label for="">Objective of Working As An Octophin:</label>
                        <textarea name="objective_in_octophin" class="form-control">{{ $data->objective_in_octophin }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="">Facebook Profile Link:</label>
                        <input type="text" name="fb_link" class="form-control" value="{{ $data->fb_link }}">
                    </div>

                    <div class="form-group">
                        <label for="">Instagram Profile Link:</label>
                        <input type="text" name="insta_link" class="form-control" value="{{ $data->insta_link }}">
                    </div>

                    <div class="form-group">
                        <label for="">Twitter Profile Link:</label>
                        <input type="text" name="twt_link" class="form-control" value="{{ $data->twt_link }}">
                    </div>

                    <div class="form-group">
                        <label for="">Linkedin Profile Link:</label>
                        <input type="text" name="in_link" class="form-control" value="{{ $data->in_link }}">
                    </div>

                    <div class="form-group">
                        <label for="">Skype ID:</label>
                        <input type="text" name="skype_id" class="form-control" value="{{ $data->skype_id }}">
                    </div>

                    {{--  <div class="form-group">
                        <label for="">Signature:</label><br>
                        <img src="{{ $data->signature }}" width="100"><br>
                        <input type="hidden" name="old_signature" value="{{ $data->signature }}">
                        <small>Update Signature?</small>
                        <input type="file" name="signature" class="form-control">
                    </div>  --}}

                    <div class="form-group">
                        <label for="">Photo:</label><br>
                        <img src="{{ $data->photo }}" width="100"><br>
                        <input type="hidden" name="old_photo" value="{{ $data->photo }}">
                        <small>Update Photo?</small>
                        <input type="file" name="photo" class="form-control">
                    </div>

                    <div class="form-group mt-4">
                        <h6>Aggrement:</h6>
                        
                        <input type="radio" name="aggreement_approved" value="accept" @if($data->aggreement_approved == 'accept') checked @endif> Accept
                        <input type="radio" name="aggreement_approved" value="deny" @if($data->aggreement_approved == 'deny') checked @endif> Deny
                    </div>

                    <button type="submit" class="btn w-100">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>


@endsection