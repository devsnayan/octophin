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
                        <form action="{{ route('update.poster',[$edit->poster_slug]) }}" method="post" enctype="multipart/form-data">
                            @csrf
        
                            <div class="form-group">
                                <label for="">Poster Title</label>
                                <input type="text" name="poster_title" class="form-control @error('poster_title') is-invalid @enderror" value="{{ $edit->poster_title }}">
                                @error('poster_title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
        
        
                            <div class="form-group">
                                <label for="uploadCover">Featured Image</label><br>
                                <img src="{{ $edit->featured_image }}" class="img-preview w-50" alt=""><br><br>
                                <input type="hidden" name="old_featured" value="{{ $edit->featured_image }}">
                                <label for="">Update Image</label>
                                <input type="file" name="featured_image" class="form-control @error('featured_image') is-invalid @enderror">
                                @error('featured_image')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="status">Update Status</label><br>
                                @if($edit->status == 'active')
                                    <input type="radio" name="status" value="active" checked> Active &nbsp;
                                    <input type="radio" name="status" value="inactive"> Inactive
                                @else
                                    <input type="radio" name="status" value="active"> Active &nbsp;
                                    <input type="radio" name="status" value="inactive" checked> Inactive
                                @endif
                            </div>
        
                            <button type="submit" class="btn btn-info">Update</button>
                        </form>
                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
