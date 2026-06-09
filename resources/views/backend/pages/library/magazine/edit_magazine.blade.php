@extends('backend.layout.master')

@section('title', 'Edit Magazine - Library - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3 class="text-center">'{{ $edit->magazine_title }}' Edit Details</h3>
                        </div>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ url('library/magazine/update/'.$edit->magazine_slug) }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="magazineTitle">Magazine Title</label>
                                <input type="text" name="magazine_title" class="form-control @error('magazine_title') is-invalid @enderror" value="{{ $edit->magazine_title }}">
                                @error('magazine_title')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="shortDescription">Short Description</label>
                                <textarea name="short_description" class="form-control @error('short_description') is-invalid @enderror">{{ $edit->short_description }}</textarea>
                                @error('short_description')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="currentCoverImage">Current Magazine Cover</label><br>
                                <input type="hidden" name="oldCover" value="{{ $edit->cover_image }}">
                                <img src="{{ $edit->cover_image }}" class="img-preview" alt=""><br>
                                <label for="uploadCover">Upload New Magazine Cover</label>
                                <input type="file" name="cover_image" class="form-control @error('cover_image') is-invalid @enderror">
                                @error('cover_image')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <button type="submit" class="btn btn-info">Update Magazine</button>
                        </form>
                        <br>
                        <a href="{{ route('library.magazine') }}" class="btn btn-primary">Back</a>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
