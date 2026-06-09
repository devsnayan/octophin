@extends('backend.layout.master')

@section('title', 'Course - Library - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3 class="text-center">'{{ $view->course_title }}' Details</h3>
                        </div>

                    </div>
                    <div class="panel-body" style="margin-top: 25px">
                        <table class="table table-bordered">

                            <tr>
                                <th width="20%">Course Title</th>
                                <td>{{ $view->course_title }}</td>
                            </tr>

                            <tr>
                                <th>Tutor Name</th>
                                <td>{{ $view->tutor_name }}</td>
                            </tr>

                            <tr>
                                <th>Short Description</th>
                                <td><p>{{ $view->short_description }}</p></td>
                            </tr>

                            <tr>
                                <th>Cover Image</th>
                                <td><img src="{{ $view->cover_image }}" class="img-preview" alt=""></td>
                            </tr>

                            <tr>
                                <th>Classes</th>
                                <td>
                                    @forelse($classes as $class)
                                        {{ $loop->iteration }}.<a href="{{ $class->class_file }}">{{ $class->class_title }}</a><br>
                                    @empty
                                        <span>No Classes Found for The Course</span>
                                    @endforelse
                                </td>
                            </tr>

                            <tr>
                                <th>Status</th>
                                <td>@if($view->status == 'active') <span class="badge badge-success">{{ $view->status }}</span> @else <span class="badge badge-warning">{{ $view->status }}</span> @endif</td>
                            </tr>
                        </table>

                        <a href="{{ route('library.courses') }}" class="btn btn-instagram">Back</a>
                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
