@extends('frontend.layout.master')
@section('title','User Dashboard Profile Update')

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

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <hr style="background:#fff; margin-bottom: 50px">            
                
                <form action="{{ route('profile.data_insert') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label for="">Father Name:</label>
                        <input type="text" class="form-control" name="father_name" value="{{ old('father_name') }}">
                    </div>

                    <div class="form-group">
                        <label for="">Mother Name:</label>
                        <input type="text" class="form-control" name="mother_name" value="{{ old('mother_name') }}">
                    </div>

                    <div class="form-group">
                        <label for="">Gender:</label><br>
                        <input type="radio" name="gender" {{ old('gender')=="male" ? 'checked' : '' }} value="male"> Male
                        <input type="radio" name="gender" {{ old('gender')=="female" ? 'checked': '' }} value="female"> Female
                    </div>

                    <div class="form-group">
                        <label for="">Date of Birth:</label>
                        <input type="date" class="form-control" name="date_of_birth" value="{{ old('date_of_birth') }}">
                    </div>

                    <div class="form-group">
                        <label for="">Present Address:</label>
                        <textarea name="present_address" class="form-control">{{ old('present_address') }}</textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="">Permanent Address:</label>
                        <textarea name="permanent_address" class="form-control">{{ old('permanent_address') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="">Country:</label>
                        <input type="text" name="country" class="form-control" value="{{ old('country') }}">
                    </div>

                    <div class="form-group">
                        <label for="">NID Number:</label>
                        <input type="text" name="nid_number" class="form-control" value="{{ old('nid_number') }}">
                    </div>

                    <div class="form-group">
                        <label for="">Passport Number:</label>
                        <input type="text" name="pid_number" class="form-control" value="{{ old('pid_number') }}">
                    </div>

                    <div class="form-group">
                        <label for="">Nationality:</label>
                        <input type="text" name="nationality" class="form-control" value="{{ old('nationality') }}">
                    </div>

                    <div class="form-group">
                        <label for="">Language:</label>
                        <input type="text" name="language" class="form-control" value="{{ old('language') }}">
                    </div>

                    <div class="form-group">
                        <label for="">Religion:</label>
                        <input type="text" name="religion" class="form-control" value="{{ old('religion') }}">
                    </div>

                    <div class="form-group">
                        <label for="">Blood Group:</label>
                        <select name="blood_group" class="form-control">
                            <option disabled selected>Your Blood Group</option>
                            <option value="a+" {{ old('blood_group') == 'a+' ? 'selected' : '' }}>A+</option>
                            <option value="a-" {{ old('blood_group') == 'a-' ? 'selected' : '' }}>A-</option>
                            <option value="b+" {{ old('blood_group') == 'b+' ? 'selected' : '' }}>B+</option>
                            <option value="b-" {{ old('blood_group') == 'b-' ? 'selected' : '' }}>B-</option>
                            <option value="ab+" {{ old('blood_group') == 'ab+' ? 'selected' : '' }}>AB+</option>
                            <option value="ab-" {{ old('blood_group') == 'ab-' ? 'selected' : '' }}>AB-</option>
                            <option value="o+" {{ old('blood_group') == 'o+' ? 'selected' : '' }}>O+</option>
                            <option value="o-" {{ old('blood_group') == 'o-' ? 'selected' : '' }}>O-</option>
                        </select>    
                    </div>

                    <div class="form-group">
                        <label for="">Designation:</label><br>
                        <input type="radio" name="designation" {{ old('designation')=="student" ? 'checked' : '' }} value="student"> Student
                        <input type="radio" name="designation" {{ old('designation')=="job-holder" ? 'checked' : '' }} value="job-holder"> Job Holder
                        <input type="radio" name="designation" {{ old('designation')=="businessman" ? 'checked' : '' }} value="businessman"> Businessman
                        <input type="radio" name="designation" {{ old('designation')=="researcher" ? 'checked' : '' }} value="researcher"> Researcher
                    </div>

                    <div class="form-group">
                        <label for="">Institute:</label>
                        <input type="text" name="institute" class="form-control" value="{{ old('institute') }}">
                    </div>

                    <div class="form-group">
                        <label for="">Field of Eexpertise:</label><br>
                        <input type="radio" name="field_of_expertise" {{ old('field_of_expertise')=="marine-science" ? 'checked' : '' }} value="marine-science"> Marine Science
                        <input type="radio" name="field_of_expertise" {{ old('field_of_expertise')=="oceanography" ? 'checked' : '' }} value="oceanography"> Oceanography
                        <input type="radio" name="field_of_expertise" {{ old('field_of_expertise')=="fisheries" ? 'checked' : '' }} value="fisheries"> Fisheries
                        <input type="radio" name="field_of_expertise" {{ old('field_of_expertise')=="other" ? 'checked' : '' }} value="other"> Other
                    </div>

                    <div class="form-group">
                        <label for="">Whats App Number:</label>
                        <input type="text" name="whats_app_number" class="form-control" value="{{ old('whats_app_number') }}">
                    </div>

                    <div class="form-group">
                        <label for="">Objective of Working As An Octophin:</label>
                        <textarea name="objective_in_octophin" class="form-control">{{ old('objective_in_octophin') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="">Facebook Profile Link:</label>
                        <input type="text" name="fb_link" class="form-control" value="{{ old('fb_link') }}">
                    </div>

                    <div class="form-group">
                        <label for="">Instagram Profile Link:</label>
                        <input type="text" name="insta_link" class="form-control" value="{{ old('insta_link') }}">
                    </div>

                    <div class="form-group">
                        <label for="">Twitter Profile Link:</label>
                        <input type="text" name="twt_link" class="form-control" value="{{ old('twt_link') }}">
                    </div>

                    <div class="form-group">
                        <label for="">Linkedin Profile Link:</label>
                        <input type="text" name="in_link" class="form-control" value="{{ old('in_link') }}">
                    </div>

                    <div class="form-group">
                        <label for="">Skype ID:</label>
                        <input type="text" name="skype_id" class="form-control" value="{{ old('skype_id') }}">
                    </div>

                    {{--  <div class="form-group">
                        <label for="">Signature:</label>
                        <input type="file" name="signature" class="form-control">
                    </div>  --}}

                    <div class="form-group">
                        <label for="">Photo:</label>
                        <input type="file" name="photo" class="form-control">
                    </div>

                    <div class="form-group mt-4">
                        <h6>Aggrement:</h6>
                        <label for="">I am applying for the approval of my membership by the Octophin Foundation authority to accept. I certify that all the information given here is true and valid. I authorize my contact details and information relating to the scope of works for which I have been approved to be displayed on the public register(s). I will not carry out any work that is beyond my scope or level of competence. I declare that my actions as a member will reflect with my work for the foundation and its goal and I agree to adhere to the organization’s rules, procedures and standards, including health and safety procedures and its equal opportunities policy in relation to its members, Volunteers and clients; to maintain the confidential information of the organization; To meet the time commitments and standards undertaken, other than unexceptional circumstances, and provide reasonable notice so that alternative arrangement can be made.</label>
                        <input type="radio" name="aggreement_approved" {{ old('aggreement_approved')=="accept" ? 'checked' : '' }} value="accept"> Accept
                        <input type="radio" name="aggreement_approved" {{ old('aggreement_approved')=="deny" ? 'checked' : '' }} value="deny"> Deny
                    </div>

                    <button type="submit" class="btn w-100">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>


@endsection