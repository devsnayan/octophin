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

        </div>
    </div>



@endsection
