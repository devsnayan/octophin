@extends('backend.layout.master')

@section('title', 'Courses - Library - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>List of All Courses</h3>
                        </div>
                        <a href="{{ route('add.course') }}" style="float: right" class="btn btn-sm btn-danger">Add New Course</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#SL</th>
                                    <th>Title</th>
                                    <th>Cover Image</th>
                                    <th>Tutor Name</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($courses as $course)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $course->course_title }}</td>
                                    <td><img class="img-preview" src="{{ $course->cover_image }}" alt="{{ $course->course_title }}"></td>
                                    <td>{{ $course->tutor_name }}</td>
                                    <td><span class="badge badge-info">{{ $course->status }}</span></td>
                                    <td>
                                        <a href="{{ url('library/course/view/'.$course->course_slug) }}" class="btn btn-sm btn-primary"><i class="fa fa-eye"></i></a>
                                        <a href="{{ url('library/course/edit/'.$course->course_slug) }}" class="btn btn-sm btn-flickr"><i class="fa fa-edit"></i></a>
                                        <a href="{{ url('library/course/remove/'.$course->course_slug) }}" id="delete" class="btn btn-sm btn-warning"><i class="fa fa-trash"></i></a>
                                    </td>
                                </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" style="text-align: center">No Data Found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
