@extends('backend.layout.master')

@section('title', 'Octophin Chapters')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>List of All Chapter</h3>
                        </div>
                        <button type="button" style="float: right" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#createChapter">Create Chapter</button>
                    </div>

                    @if(session()->has('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session()->get('success') }}
                        </div>
                    @endif

                    <div class="panel-body" style="margin-top: 25px">
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th>#SL</th>
                                <th>Chapter</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($chapters as $chapter)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $chapter->chapter_name }}</td>
                                    <td>{{ $chapter->status }}</td>
                                    <td>
                                        <a data-id="{{ $chapter->id }}" class="btn btn-sm editChapterData btn-flickr"><i class="fa fa-edit"></i></a>
                                        <a href="{{ route('chapter.remove',[$chapter->id]) }}" id="delete" class="btn btn-sm btn-warning"><i class="fa fa-trash"></i></a>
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



<!-- Insert Modal -->
<div class="modal fade" id="createChapter" tabindex="-1" role="dialog" aria-labelledby="createChapterLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="createChapterLabelTitle">Chapter Create</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{ route('chapter.store') }}" method="post">
          @csrf
        <div class="modal-body">
            <div class="form-group">
                <input type="text" placeholder="chapter name" name="chapter_name" class="form-control">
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


<!-- Edit Modal -->
<div class="modal fade" id="editChapter" tabindex="-1" role="dialog" aria-labelledby="editChapterLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editChapterLabelTitle">Chapter Edit</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{ route('chapter.update') }}" method="post">
          @csrf
          <input type="hidden" name="id" id="chapterID">
        <div class="modal-body">
            <div class="form-group">
                <input type="text" id="chapterName" name="chapter_name" class="form-control">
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
    $(".editChapterData").click(function(){
        var id = $(this).data("id");
        $('#editChapter').modal('show');
        $('#chapterID').val(id);
        editChapterData(id);
    });

    function editChapterData(id){
        axios.get('chapter-data/'+id)
        .then(function(response){
            $('#chapterName').val(response.data.chapter_name);
        })
        .catch(function(error){
            console.log('Something Went Wrong');
        })
    }
</script>

@endsection