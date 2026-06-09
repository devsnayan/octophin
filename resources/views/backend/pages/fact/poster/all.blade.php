@extends('backend.layout.master')

@section('title', 'Posters - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>List of All Posters</h3>
                        </div>
                        <button type="button" style="float: right" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#createPoster">Create Poster</button>
                    </div>

                    @if(session()->has('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session()->get('success') }}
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
                                <th>Cover Image</th>
                                <th>Title</th>
                                <th>Action</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($posters as $cont)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><img width="100px" src="{{ $cont->featured_image }}" alt="{{ $cont->content_name }}"></td>
                                    <td>{{ $cont->poster_title }}</td>
                                    <td>
                                        <a href="{{ route('poster.add_image',[$cont->poster_slug]) }}" class="btn btn-sm btn-primary"><i class="fa fa-picture-o"></i></a>
                                        <a href="{{ route('poster.edit',[$cont->poster_slug]) }}" class="btn btn-sm btn-flickr"><i class="fa fa-edit"></i></a>
                                        <a href="{{ route('poster.remove',[$cont->poster_slug]) }}" id="delete" class="btn btn-sm btn-warning"><i class="fa fa-trash"></i></a>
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
<div class="modal fade" id="createPoster" tabindex="-1" role="dialog" aria-labelledby="createPosterLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="createPosterLabelTitle">Create Poster</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{ route('poster.added') }}" method="post" enctype="multipart/form-data">
          @csrf
        <div class="modal-body">
            <div class="form-group">
                <label for="">Poster Title</label>
                <input type="text" name="poster_title" class="form-control">
            </div>

            <div class="form-group">
                <label for="">Featured Image</label>
                <input type="file" name="featured_image" class="form-control">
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
