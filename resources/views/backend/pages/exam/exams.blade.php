@extends('backend.layout.master')

@section('title', 'Exam List - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>List of All Exams</h3>
                        </div>
                        <a href="{{ route('create.exam') }}" style="float: right" class="btn btn-sm btn-danger">Create New Exam</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">
                        <table class="table table-bordered text-center">
                            <thead>
                            <tr>
                                <th class="text-center">#SL</th>
                                <th class="text-center">Exam Title</th>
                                <th class="text-center">Course</th>
                                <th class="text-center">Total Questions</th>
                                <th class="text-center">Time Limit</th>
                                <th class="text-center">Exam Date</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Question</th>
                                <th class="text-center">Action</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($exams as $ex)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $ex->exam_title }}</td>
                                    <td>{{ $ex->course->course_title }}</td>
                                    <td>{{ $ex->total_questions }}</td>
                                    <td>{{ $ex->time_limits }} mins</td>
                                    <td>{{ Carbon\Carbon::make($ex->exam_date)->format('d M, y') }}</td>
                                    <td><span class="badge badge-info">{{ $ex->status }}</span></td>
                                    <td>
                                        @if(\App\Models\Question::where('exam_id',$ex->id)->count() < $ex->total_questions)
                                        <a href="{{ url('exam/questions/add/'.$ex->exam_slug) }}" class="btn btn-sm btn-facebook" style="margin-bottom:5px">Add Question</a>
                                        @endif
                                        <a href="{{ url('exam/questions/view/'.$ex->exam_slug) }}" class="btn btn-sm btn-instagram">view Questions</a>
                                    </td>

                                    <td>
                                        <a href="{{ url('exam/view/'.$ex->exam_slug) }}" class="btn btn-sm btn-primary"><i class="fa fa-eye"></i></a>
                                        <a href="{{ url('exam/edit/'.$ex->exam_slug) }}" class="btn btn-sm btn-flickr"><i class="fa fa-edit"></i></a>
                                        <a href="{{ url('exam/remove/'.$ex->exam_slug) }}" id="delete" class="btn btn-sm btn-warning"><i class="fa fa-trash"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" style="text-align: center">No Data Found</td>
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
