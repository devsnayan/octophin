@extends('backend.layout.master')

@section('title', 'Registrations - Events - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>All Registration</h3>
                        </div>
                        <button type="button" class="btn btn-sm btn-danger" style="float: right" data-toggle="modal" data-target="#sendBulkMail">Send Bulk Mail</button>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th>#SL</th>
                                <th>Photo</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($registers as $user)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><img class="img-preview" src="{{ $user->photo }}"></td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                          <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#showUser{{ $user->id }}"><i class="fa fa-eye"></i></button>
                                        <a href="{{ route('member.remove',[$user->id]) }}" id="delete" class="btn btn-sm btn-warning"><i class="fa fa-trash"></i></a>
                                    </td>
                                </tr>

                                <!-- Modal -->
<div class="modal fade" id="showUser{{ $user->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Member Details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

            <div class="row">
                  <div class="col-md-6 col-12">
                        <div class="form-group">
                              <label for="">Photo</label><br>
                              <img class="img-preview" src="{{ $user->photo }}" width="120px">
                        </div>
            
                        <div class="form-group">
                              <label for="">Name</label>
                              <input type="text" readonly value="{{ $user->name }}" class="form-control">
                        </div>
            
                        <div class="form-group">
                              <label for="">Gender</label>
                              <input type="text" readonly value="{{ $user->gender }}" class="form-control">
                        </div>
            
                       
                  </div>
                  <div class="col-md-6 col-12">

                        <div class="form-group">
                              <label for="">Email</label>
                              <input type="text" readonly value="{{ $user->email }}" class="form-control">
                        </div>
            
                        <div class="form-group">
                              <label for="">Phone Number</label>
                              <input type="text" readonly value="{{ $user->phone_number }}" class="form-control">
                        </div>
                        <div class="form-group">
                              <label for="">Country</label>
                              <input type="text" readonly value="{{ $user->country }}" class="form-control">
                        </div>
            
                       
            
                        <div class="form-group">
                              <label for="">Designation</label>
                              <input type="text" readonly value="{{ $user->designation }}" class="form-control">
                        </div>
            
                        <div class="form-group">
                              <label for="">Institute</label>
                              <input type="text" readonly value="{{ $user->institute }}" class="form-control">
                        </div>
                       
            
                        <div class="form-group">
                              <label for="">Expertise</label>
                              <input type="text" readonly value="{{ $user->field_of_expertise }}" class="form-control">
                        </div>
                  </div>
            </div>

           
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align: center">No Data Found</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>

                        {{ $registers->links() }}

                    </div>
                </div>

            </div>

        </div>
    </div>


    <div class="modal fade" id="sendBulkMail" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Member Details</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
    
                <form action="{{ route('event.mail') }}" method="post">
                      @csrf
                      <input type="hidden" name="_event" value="{{ $slug }}">
                      <div class="form-group">
                        <label for="">Mail Subject</label>
                        <input type="text" name="event_mail_subject" class="form-control" value="{{ old('event_mail_subject') }}">
                      </div>
                      <div class="form-group">
                        <label for="">Mail Body</label>
                        <textarea name="event_mail_body" class="form-control">{{ old('event_mail_body') }}</textarea>
                      </div>

                      <button type="submit" class="btn btn-success">Send</button>
                </form>
    
               
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

@endsection

