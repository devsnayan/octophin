@extends('backend.layout.master')

@section('title', 'Octophin Chapters')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>What We Do</h3>
                        </div>
                        <button type="button" style="float: right" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#addWeDo">Add Item</button>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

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
                                <th>Title</th>
                                <th width="50%">Description</th>
                                <th>Cover</th>
                                <th>Action</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($dos as $do)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $do->we_do_title }}</td>
                                    <td>{{ $do->we_do_description }}</td>
                                    <td><img src="{{ $do->cover_image }}" class="img-preview"></td>
                                    <td>
                                        <a href="{{ url('wwd/edit/'.$do->id) }}" class="btn btn-sm btn-flickr"><i class="fa fa-edit"></i></a>
                                        <a href="{{ url('wwd/remove/'.$do->id) }}" class="btn btn-sm btn-warning"><i class="fa fa-trash"></i></a>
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
<div class="modal fade" id="addWeDo" tabindex="-1" role="dialog" aria-labelledby="addWeDoLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addWeDoLabelTitle">What We Do</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{ route('wedo.store') }}" method="post" enctype="multipart/form-data">
          @csrf
        <div class="modal-body">
            <div class="form-group">
                <label for="">Item Title</label>
                <input type="text" name="we_do_title" class="form-control">
            </div>
            <div class="form-group">
                <label for="">Item Description</label>
                <textarea name="we_do_description" class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label for="">Cover Image</label>
                <input type="file" name="cover_image" class="form-control">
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
