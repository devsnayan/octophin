@extends('backend.layout.master')
@section('title', 'Octophin User')
@section('main')


<div id="main-wrapper">
      <div class="row">

          <div class="col-md-12">

              <div class="panel panel-white">
                  <div class="panel-heading clearfix">
                      <div class="panel-title">
                          <h3>Change {{ $user->name.'\'s' }} Role</h3>
                      </div>
                      
                  </div>

                  <div class="panel-body" style="margin-top: 25px">
                      <div class="row">
                          <div class="col-md-6 col-12">

                              <form action="{{ route('update.role',[$user->id]) }}" method="post">
                                    @csrf
                                    @method('put')

                                    @if(session()->has('danger'))
                                        <div class="alert alert-danger" role="alert">
                                            {{ session()->get('danger') }}
                                        </div>
                                    @endif

                                    <div class="form-group">
                                          <label for="role">Role:</label>
                                          <select name="role" style="width: 100%; padding: 7px; border-radius: 2px; border: 1px solid gray">
                                                <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                                                <option value="student" {{ $user->role == 'student' ? 'selected' : '' }}>Student</option>
                                          </select>
                                    </div>

                                    <div class="form-group">
                                          <label for="user_type">User Type:</label>
                                          <select name="user_type" style="width: 100%; padding: 7px; border-radius: 2px; border: 1px solid gray">
                                                <option value="professional" {{ $user->user_type == 'professional' ? 'selected' : '' }}>Professional</option>
                                                <option value="emerging-professional" {{ $user->user_type == 'emerging-professional' ? 'selected' : '' }}>Emerging Professional</option>
                                                <option value="retired-professional" {{ $user->user_type == 'retired-professional' ? 'selected' : '' }}>Retired Professional</option>
                                                <option value="life" {{ $user->user_type == 'life' ? 'selected' : '' }}>Life</option>
                                                <option value="student" {{ $user->user_type == 'student' ? 'selected' : '' }}>Student</option>
                                                <option value="corporate-large" {{ $user->user_type == 'corporate-large' ? 'selected' : '' }}>Corporate Large</option>
                                                <option value="corporate-small" {{ $user->user_type == 'corporate-small' ? 'selected' : '' }}>Corporate Small</option>
                                                <option value="non-profite" {{ $user->user_type == 'non-profite' ? 'selected' : '' }}>Non Profite</option>
                                          </select>
                                    </div>

                                    <button type="submit" class="btn btn-primary">Update</button>
                              </form>

                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
</div>



<script>

</script>

@endsection