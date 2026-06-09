@extends('backend.layout.master')

@section('title', 'Add Social Image')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Add To Social</h3>
                        </div>
                        <a href="#" style="float: right" class="btn btn-sm btn-danger">Gallery</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ route('image.store') }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="mediaImage">Upload Image</label>
                                <input type="file" name="social_image" class="form-control @error('course_title') is-invalid @enderror">
                                @error('social_image')
                                    <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="shortDescription">Social Media Link</label>
                                <input type="text" name="social_link" value="{{ old('social_link') }}" class="form-control @error('social_link') is-invalid @enderror">
                                @error('social_link')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="shortDescription">Short Description</label>
                                <textarea name="media_description" class="form-control @error('media_description') is-invalid @enderror" maxlength="150" placeholder="Maximum 150 characters allowed"></textarea>
                                @error('media_description')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <button type="submit" class="btn btn-info">Add Media</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
