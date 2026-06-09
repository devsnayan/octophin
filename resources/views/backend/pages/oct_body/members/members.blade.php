@extends('backend.layout.master')

@section('title', 'Octophin Body Members')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>List of Octophin Body</h3>
                        </div>
                        <button type="button" style="float: right" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#addBodyMember">Add Member</button>
                    </div>

                    @if(session()->has('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session()->get('success') }}
                        </div>
                    @endif
                    
                    @if(session()->has('warning'))
                        <div class="alert alert-warning" role="alert">
                            {{ session()->get('warning') }}
                        </div>
                    @endif 
                    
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
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th>#SL</th>
                                <th>Photo</th>
                                <th>Member Name</th>
                                <th width="15%">Member Type</th>
                                <th width="30%">Description</th>
                                <th width="20%">Action</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($members as $member)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><img src="{{ $member->member_photo }}" width="60px"></td>
                                    <td>{{ $member->member_name }}</td>
                                    <td>{{ $member->body->octophin_body }}</td>
                                    <td>{{ $member->short_description }}</td>
                                    <td>
                                        {{--  <a href="" class="btn btn-sm btn-info"><i class="fa fa-eye"></i></a>  --}}
                                        <a href="{{ route('edit.body_member',[$member->id]) }}" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>
                                        <a href="{{ route('remove.body_member',[$member->id]) }}" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></a>
                                        <a href="{{ route('locale.body_member',[$member->id]) }}" class="btn btn-sm btn-success"><i class="fa fa-language"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align: center">No Data Found</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>



<!-- Modal -->
<div class="modal fade" id="addBodyMember" tabindex="-1" role="dialog" aria-labelledby="addBodyMemberLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addBodyMemberLabel">Add Octophin Body Member</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{ route('store.member') }}" method="post" enctype="multipart/form-data">
          @csrf
        <div class="modal-body">


            <div class="form-group">
                <label for="octophinBody">Select Octophin Body</label>
                <select name="body_id" style="width: 100%; padding: 7px; border-radius: 2px; border: 1px solid gray">
                    <option selected disabled>Select One</option>
                    @foreach ($bodies as $body)
                        <option value="{{ $body->id }}">{{ $body->octophin_body }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="octophinBody">Select User</label>
                <select name="user_id" style="width: 100%; padding: 7px; border-radius: 2px; border: 1px solid gray">
                    <option selected disabled>Select One</option>
                    @foreach ($users as $body)
                        <option value="{{ $body->id }}">{{ $body->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group">
                <label for="designation">Designation</label>
                <input name="designation" class="form-control" placeholder="Member Designation" old={{ old('designation') }}>
            </div>

            <div class="form-group">
                <label for="shortDescription">Short Description</label>
                <textarea name="short_description" class="form-control" maxlength="100" placeholder="Write a short description within 100 characters...."></textarea>
            </div>

        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Add New</button>
        </div>

      </form>

      
    </div>
  </div>
</div>

@endsection
