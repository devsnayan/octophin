@extends('backend.layout.master')

@section('title', 'Octophin New Users')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>User Details</h3>
                        </div>
                        
                    </div>

                    <div class="panel-body" style="margin-top: 25px">
                        <div class="row">
                            <div class="col-md-6 col-12">
                                <table class="table table-striped table-bordered">
                                    <tr>
                                        <th>Photo</th>
                                        <td><img src="{{ $user->user[0]->photo }}" height="100"></td>
                                    </tr>

                                    <tr>
                                        <th>Full Name</th>
                                        <td>{{ $user->name }}</td>
                                    </tr>

                                    <tr>
                                        <th>Email Address</th>
                                        <td>{{ $user->email }}</td>
                                    </tr>

                                    <tr>
                                        <th>Phone Number</th>
                                        <td>{{ $user->phone_number }}</td>
                                    </tr>

                                    <tr>
                                        <th>Whats App Number</th>
                                        <td>{{ $user->user[0]->whats_app_number }}</td>
                                    </tr>

                                    <tr>
                                        <th>Father Name</th>
                                        <td>{{ $user->user[0]->father_name }}</td>
                                    </tr>

                                    <tr>
                                        <th>Mother Name</th>
                                        <td>{{ $user->user[0]->mother_name }}</td>
                                    </tr>
                                </table>
                            </div>

                            <div class="col-md-6 col-12">
                                <table class="table table-striped table-bordered">
                                    <tr>
                                        <th>Gender</th>
                                        <td class="text-capitalize">{{ $user->user[0]->gender }}</td>
                                    </tr>

                                    <tr>
                                        <th>Date of Birth</th>
                                        <td>{{ Carbon\Carbon::make($user->user[0]->date_of_birth)->format('d M, Y') }}</td>
                                    </tr>

                                    <tr>
                                        <th>Present Address</th>
                                        <td>{{ $user->user[0]->present_address }}</td>
                                    </tr>

                                    <tr>
                                        <th>Permanent Address</th>
                                        <td>{{ $user->user[0]->permanent_address }}</td>
                                    </tr>

                                    <tr>
                                        <th>Country</th>
                                        <td>{{ $user->user[0]->country }}</td>
                                    </tr>

                                    <tr>
                                        <th>NID Number</th>
                                        <td>{{ $user->user[0]->nid_number }}</td>
                                    </tr>

                                    <tr>
                                        <th>Passport Number</th>
                                        <td>{{ $user->user[0]->pid_number }}</td>
                                    </tr>

                                    <tr>
                                        <th>Nationality</th>
                                        <td>{{ $user->user[0]->nationality }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 col-12">
                                <table class="table table-striped table-bordered">
                                    

                                    <tr>
                                        <th>Language</th>
                                        <td>{{ $user->user[0]->language }}</td>
                                    </tr>

                                    <tr>
                                        <th>Religion</th>
                                        <td>{{ $user->user[0]->religion }}</td>
                                    </tr>

                                    <tr>
                                        <th>Blood Group</th>
                                        <td class="text-capitalize">{{ $user->user[0]->blood_group }}</td>
                                    </tr>

                                    <tr>
                                        <th>Designation</th>
                                        <td>{{ $user->user[0]->designation }}</td>
                                    </tr>

                                    <tr>
                                        <th>Institute</th>
                                        <td>{{ $user->user[0]->institute }}</td>
                                    </tr>

                                    <tr>
                                        <th>Field of Expertise</th>
                                        <td>{{ $user->user[0]->field_of_expertise }}</td>
                                    </tr>

                                    <tr>
                                        <th>Objective</th>
                                        <td>{{ $user->user[0]->objective_in_octophin }}</td>
                                    </tr>

                                    <tr>
                                        <th>Aggrement</th>
                                        <td><span class="badge badge-info">{{ $user->user[0]->aggreement_approved }}</span></td>
                                    </tr>

                                    <tr>
                                        <th>Signature</th>
                                        <td><img src="{{ $user->user[0]->signature }}" height="60"></td>
                                    </tr>

                                    <tr>
                                        <th>User Role</th>
                                        <td>{{ $user->role." ".$user->user_type }}</td>
                                    </tr>
                                </table>
                            </div>


                            <div class="col-md-6 col-12">
                                <table class="table table-striped table-bordered">
                                    <tr>
                                        <th>Facebook Id</th>
                                        <td>{{ $user->user[0]->fb_id }}</td>
                                    </tr>

                                    <tr>
                                        <th>Instagram Id</th>
                                        <td>{{ $user->user[0]->insta_id }}</td>
                                    </tr>

                                    <tr>
                                        <th>Linkedin Id</th>
                                        <td>{{ $user->user[0]->in_id }}</td>
                                    </tr>

                                    <tr>
                                        <th>Twitter Id</th>
                                        <td>{{ $user->user[0]->twt_id }}</td>
                                    </tr>

                                    <tr>
                                        <th>Skype Id</th>
                                        <td>{{ $user->user[0]->skype_id }}</td>
                                    </tr>

                                    <tr>
                                        <th>Status</th>
                                        <td>@if($user->status == '0') <span class="badge badge-warning">pending</span> @else <span class="badge badge-success">approved</span> @endif</td>
                                    </tr>
                                </table>

                                @if($user->status == 0)
                                    <a href="{{ route('approve.user',[$user->id]) }}" class="btn btn-sm btn-success">Approved Now</a>
                                @endif    
                            </div>
                        </div>
                        
                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
