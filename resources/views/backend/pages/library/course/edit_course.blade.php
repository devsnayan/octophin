@extends('backend.layout.master')

@section('title', 'Edit Course - Library - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3 class="text-center">'{{ $edit->course_title }}' Edit Details</h3>
                        </div>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ url('library/course/update/'.$edit->course_slug) }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="courseTitle">Course Title</label>
                                <input type="text" name="course_title" class="form-control @error('course_title') is-invalid @enderror" value="{{ $edit->course_title }}">
                                @error('course_title')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="authorName">Tutor Name</label>
                                <input type="text" name="tutor_name" class="form-control @error('tutor_name') is-invalid @enderror" value="{{ $edit->tutor_name }}">
                                @error('tutor_name')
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
                                <label for="currentCoverImage">Current Course Cover</label><br>
                                <input type="hidden" name="oldCover" value="{{ $edit->cover_image }}">
                                <img src="{{ $edit->cover_image }}" class="img-preview" alt=""><br>
                                <label for="updateCover">Upload New Cover Image</label>
                                <input type="file" name="cover_image" class="form-control @error('cover_image') is-invalid @enderror">
                                @error('cover_image')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <div class="form-group">
                                <label for="shortDescription">Registration Status</label><br>
                                <input type="radio" name="status" value="active" {{ $edit->status == 'active' ? 'checked' : ''}}> Registration Open
                                <input type="radio" name="status" value="inactive" {{ $edit->status == 'inactive' ? 'checked' : ''}}> Registration Closed
                                @error('short_description')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <button type="submit" class="btn btn-info">Update Course</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
