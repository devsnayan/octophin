@extends('backend.layout.master')

@section('title', 'Add New Course - Library - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Add New Class</h3>
                        </div>
                        <a href="{{ route('course.classes') }}" style="float: right" class="btn btn-sm btn-danger">All Classes</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ route('class.added') }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="classTitle">Class Title</label>
                                <input type="text" name="class_title" class="form-control @error('class_title') is-invalid @enderror" value="{{ old('class_title') }}">
                                @error('class_title')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="courseSelect">Select Course</label>
                                <select name="course_id" class="@error('course_id') is-invalid @enderror" style="padding: 7px; width: 100%; border: 1px solid #E2E2E2; border-radius: 2px">
                                    <option disabled selected>Select A Course</option>
                                    @forelse($courses as $course)
                                        <option value="{{ $course->id }}" {{ (old('course_id') == $course->id ? 'selected' : '') }}>{{ $course->course_title }}</option>
                                    @empty
                                        <option>Active Course Unavailable</option>
                                    @endforelse
                                </select>
                                @error('course_id')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror

                            </div>


                            <div class="form-group">
                                <label for="uploadCover">Upload Class File/Document</label>
                                <input type="file" name="class_file" class="form-control @error('class_file') is-invalid @enderror">
                                @error('class_file')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <button type="submit" class="btn btn-info">Add Class</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
