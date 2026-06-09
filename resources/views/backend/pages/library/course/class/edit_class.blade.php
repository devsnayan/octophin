@extends('backend.layout.master')

@section('title', 'Edit Class - Library - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3 class="text-center">'{{ $edit->class_title }}' Edit Details</h3>
                        </div>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ url('library/course/class/update/'.$edit->class_slug) }}" method="post" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <label for="classTitle">Class Title</label>
                                <input type="text" name="class_title" class="form-control @error('class_title') is-invalid @enderror" value="{{ $edit->class_title }}">
                                @error('class_title')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <div class="form-group">
                                <label for="courseSelect">Course</label>
                                <select name="course_id" class="@error('course_id') is-invalid @enderror" style="padding: 7px; width: 100%; border: 1px solid #E2E2E2; border-radius: 2px">
                                    <option value="{{ $edit->course_id }}" selected>{{ $edit->course->course_title }}</option>
                                    @forelse($courses as $course)
                                        <option value="{{ $course->id }}">{{ $course->course_title }}</option>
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
                                <label for="currentFile">Current Class File/Document</label><br>
                                <a href="{{ $edit->class_file }}" class="btn btn-sm btn-danger">File</a><br><br>
                                <label for="updateFile">Update Class File/Document</label>
                                <input type="hidden" name="oldFile" value="{{ $edit->class_file }}">
                                <input type="file" name="class_file" class="form-control @error('class_file') is-invalid @enderror">
                                @error('class_file')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>


                            <button type="submit" class="btn btn-info">Update Class</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
