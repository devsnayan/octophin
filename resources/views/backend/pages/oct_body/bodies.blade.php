@extends('backend.layout.master')

@section('title', 'Octophin Body')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>List of Octophin Body</h3>
                        </div>
                        <button type="button" style="float: right" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#bodyCreateBody">Create Category</button>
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
                                <th>Octophin Body</th>
                                <th>Translated Title (BN)</th>
                                <th>Action</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($bodies as $body)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $body->octophin_body }}</td>
                                    <td>{{ $body->bn_title }}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-flickr" data-toggle="modal" data-target="#bodyEdit{{ $body->id }}"><i class="fa fa-edit"></i></button>
                                        <a href="{{ url('octophin/body/remove/'.$body->id) }}" id="delete" class="btn btn-sm btn-warning"><i class="fa fa-trash"></i></a>
                                    </td>
                                </tr>


                                
<!-- Modal -->
<div class="modal fade" id="bodyEdit{{ $body->id }}" tabindex="-1" role="dialog" aria-labelledby="bodyCreateBodyLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Octophin Body Title Update</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{ route('body.update',[$body->id]) }}" method="post">
          @csrf
        <div class="modal-body">
            <div class="form-group">
                <input type="text" value="{{ $body->octophin_body }}" name="octophin_body" class="form-control"><br>
                <div class="form-group">
                    <label for="">Translation (BN)</label>
                    <input type="text" value="{{ $body->bn_title }}" name="bn_title" class="form-control">
                </div>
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
<div class="modal fade" id="bodyCreateBody" tabindex="-1" role="dialog" aria-labelledby="bodyCreateBodyLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Octophin Body Category Add</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{ route('body.store') }}" method="post">
          @csrf
        <div class="modal-body">
            <div class="form-group">
                <input type="text" placeholder="Executive Body" name="octophin_body" class="form-control">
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
