@extends('backend.layout.master')

@section('title', 'Octophin Edit Member Details')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Edit Member Details</h3>
                        </div>
                    </div>
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="panel-body" style="margin-top: 25px">
                        
                        <form action="{{ route('update.body_member') }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                            <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="octophinBody">Select Octophin Body</label>
                                <select name="body_id" style="width: 100%; padding: 7px; border-radius: 2px; border: 1px solid gray">
                                    @foreach ($bodies as $body)
                                        <option value="{{ $body->id }}" @if($member->body_id == $body->id) selected @endif>{{ $body->octophin_body }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="Name">Member Name</label>
                                <input type="text" name="member_name" value="{{ $member->member_name }}" class="form-control">
                            </div>
                
                            <div class="form-group">
                                <label for="phone">Designation</label>
                                <input type="text" name="member_designation" placeholder="CEO & Founder" value="{{ $member->member_designation }}" class="form-control">
                            </div>
                
                            <div class="form-group">
                                <label for="phone">Whats App Number</label>
                                <input type="text" name="phone_number" placeholder="+880 123 4567899" value="{{ $member->phone_number }}" class="form-control">
                            </div>
                
                            <div class="form-group">
                                <label for="phone">Email Address</label>
                                <input type="text" name="email_address" placeholder="member@mail.com" value="{{ $member->email_address }}" class="form-control">
                            </div>
                
                            <div class="form-group">
                                <label>Current Photo</label><br>
                                <img src="{{ $member->member_photo }}" style="height:60px"><br><br>
                                <input type="hidden" name="old_member_photo" value="{{ $member->member_photo }}" class="form-control">
                                <label for="photo">Update Photo</label>
                                <input type="file" name="member_photo" value="{{ $member->member_photo }}" class="form-control">
                            </div>
    
                        </div>
                        <input type="hidden" name="id" value="{{ $member->id }}">
                            <div class="col-md-6 col-12">
                                      <div class="form-group">
                                          <label for="shortDescription">Short Description</label>
                                          <textarea name="short_description" class="form-control" maxlength="100" placeholder="Write a short description within 100 characters....">{{ $member->short_description }}</textarea>
                                      </div>
                          
                         
                                      <div class="form-group">
                                          <label for="fb">Facebook Link</label>
                                          <input type="text" name="fb_link" value="{{ $member->fb_link }}" placeholder="https://facebook.com/member" class="form-control">
                                      </div>
                          
                                      <div class="form-group">
                                          <label for="in">Instagram Link</label>
                                          <input type="text" name="insta_link" value="{{ $member->insta_link }}" placeholder="https://instagram.com/in/member" class="form-control">
                                      </div>
                          
                                      <div class="form-group">
                                          <label for="twt">Twitter Link</label>
                                          <input type="text" name="twt_link" value="{{ $member->twt_link }}" placeholder="https://twitter.com/member" class="form-control">
                                      </div>
                          
                                      <div class="form-group">
                                          <label for="in">Linkedin Link</label>
                                          <input type="text" name="in_link" value="{{ $member->in_link }}" placeholder="https://linkedin.com/in/member" class="form-control">
                                      </div>
                          
                                      <div class="form-group">
                                          <label for="gPlus">Skype ID</label>
                                          <input type="text" name="skype_id" value="{{ $member->skype_id }}" placeholder="https://plus.google.com/member" class="form-control">
                                      </div>

                                      <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                    </div>
                              
             
                  
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
