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

                    <div class="panel-body" style="margin-top: 25px">
                        <form action="{{ url('wwd/update/'.$do->id) }}" method="post" enctype="multipart/form-data">
                            @csrf
                              <div class="form-group">
                                  <label for="">Item Title</label>
                                  <input type="text" name="we_do_title" value="{{ $do->we_do_title }}" class="form-control">
                              </div>
                              <div class="form-group">
                                  <label for="">Item Description</label>
                                  <textarea name="we_do_description" class="form-control">{{ $do->we_do_description }}</textarea>
                              </div>
                              <div class="form-group">
                                  <img src="{{ $do->cover_image }}" class="img-preview"><br><br>
                                  <input type="hidden" name="old_cover_image" value="{{ $do->cover_image }}">
                                  <label for="">Update Image</label>
                                  <input type="file" name="cover_image" class="form-control">
                              </div>

                              <button type="submit" class="btn btn-info">Update</button>
                  
                        </form>
                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
