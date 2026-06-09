@extends('backend.layout.master')
@section('title', 'Chapter Members')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Chapter Members</h3>
                        </div>
                        <button type="button" style="float: right" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#addChapterMember">Add Member</button>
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
                                <th>Designation</th>
                                <th>Chapter Name</th>
                                <th>Action</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($members as $member)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><img src="{{ !empty($member->member->user[0]->photo) ? $member->member->user[0]->photo : ".." }}" width="60px"></td>
                                    <td>{{ $member->member->name }}</td>
                                    <td>{{ $member->designation }}</td>
                                    <td>{{ $member->chapter->chapter_name }}</td>
                                    <td>
                                        <a data-id="{{ $member->id }}" class="btn editChapterMember btn-sm btn-info"><i class="fa fa-edit"></i></a>
                                        <a href="{{ route('remove.member.chapter',[$member->id]) }}" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></a>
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
<div class="modal fade" id="addChapterMember" tabindex="-1" role="dialog" aria-labelledby="addChapterMemberLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addChapterMemberLabel">Add Member</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{ route('store.chapter.member') }}" method="post">
          @csrf
        <div class="modal-body">


            <div class="form-group">
                <label for="chapter">Select Chapter</label>
                <select name="chapter_id" style="width: 100%; padding: 7px; border-radius: 2px; border: 1px solid gray">
                    <option selected disabled>Select One</option>
                    @foreach ($chapters as $chapter)
                        <option value="{{ $chapter->id }}">{{ $chapter->chapter_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="member">Select User</label>
                <select name="user_id" style="width: 100%; padding: 7px; border-radius: 2px; border: 1px solid gray">
                    <option selected disabled>Select One</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="member">Role In Chapter (Designation)</label>
                <input type="text" name="designation" class="form-control">
                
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



<!-- Modal -->
<div class="modal fade" id="editChapterMember" tabindex="-1" role="dialog" aria-labelledby="editChapterMemberLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editChapterMemberLabel">Add Member</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{ route('update.chapter.member') }}" method="post">
          @csrf
        <div class="modal-body">

            <input type="hidden" id="Id" name="id">

            <div class="form-group">
                <label for="member">Update Role/Designation</label>
                <input type="text" id="memberDesignation" name="designation" class="form-control">
                
            </div>

        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Update</button>
        </div>

      </form>

      
    </div>
  </div>
</div>

@endsection


@section('script')

<script>
    $('.editChapterMember').click(function(){
        $('#editChapterMember').modal('show');
        var id = $(this).data('id');
        $('#Id').val(id);

        axios.get('get-chapter-member-data/'+id)
        .then(function(response){
            $('#memberDesignation').val(response.data.designation);
        })
        .catch(function(error){
            //
        })
    })
</script>


@endsection