@extends('backend.layout.master')

@section('title', 'Add New Course - Library - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Add New Course</h3>
                        </div>
                        <a href="{{ route('library.courses') }}" style="float: right" class="btn btn-sm btn-danger">All Courses</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ route('course.added') }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="courseTitle">Course Title</label>
                                <input type="text" name="course_title" class="form-control @error('course_title') is-invalid @enderror" value="{{ old('course_title') }}">
                                @error('course_title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="tutorName">Tutor Name</label>
                                <input type="text" name="tutor_name" class="form-control @error('tutor_name') is-invalid @enderror" value="{{ old('tutor_name') }}">
                                @error('tutor_name')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="shortDescription">Short Description</label>
                                <textarea name="short_description" class="form-control @error('short_description') is-invalid @enderror" placeholder="Short Description on Course">{{ old('short_description') }}</textarea>
                                @error('short_description')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="uploadCover">Upload Course Cover</label>
                                <input type="file" name="cover_image" class="form-control @error('cover_image') is-invalid @enderror">
                                @error('cover_image')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <button type="submit" class="btn btn-info">Add Course</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
