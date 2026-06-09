@extends('backend.layout.master')

@section('title', 'Classes - Courses - Library - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>List of All Classes</h3>
                        </div>
                        <a href="{{ route('add.class') }}" style="float: right" class="btn btn-sm btn-danger">Add New Class</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th>#SL</th>
                                <th>Class Title</th>
                                <th>Course Name</th>
                                <th>Tutor Name</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($classes as $class)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $class->class_title }}</td>
                                    <td>{{ $class->course->course_title }}</td>
                                    <td>{{ $class->course->tutor_name }}</td>
                                    <td><span class="badge badge-info">{{ $class->status }}</span></td>
                                    <td>
{{--                                        <a href="{{ url('library/course/class/view/'.$class->class_slug) }}" class="btn btn-sm btn-primary"><i class="fa fa-eye"></i></a>--}}
                                        <a href="{{ url('library/course/class/edit/'.$class->class_slug) }}" class="btn btn-sm btn-flickr"><i class="fa fa-edit"></i></a>
                                        <a href="{{ url('library/course/class/remove/'.$class->class_slug) }}" id="delete" class="btn btn-sm btn-warning"><i class="fa fa-trash"></i></a>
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
