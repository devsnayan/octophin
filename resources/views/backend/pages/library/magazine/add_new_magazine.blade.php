@extends('backend.layout.master')

@section('title', 'Add New Magazine - Library - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Add New Magazine</h3>
                        </div>
                        <a href="{{ route('library.magazine') }}" style="float: right" class="btn btn-sm btn-danger">All Magazines</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ route('magazine.added') }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="magazineTitle">Magazine Title</label>
                                <input type="text" name="magazine_title" class="form-control @error('magazine_title') is-invalid @enderror" value="{{ old('magazine_title') }}">
                                @error('magazine_title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="shortDescription">Short Description</label>
                                <textarea name="short_description" class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description') }}</textarea>
                                @error('short_description')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="uploadCover">Upload Magazine Cover</label>
                                <input type="file" name="cover_image" class="form-control @error('cover_image') is-invalid @enderror">
                                @error('cover_image')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <button type="submit" class="btn btn-info">Add Magazine</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
