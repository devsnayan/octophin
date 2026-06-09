@extends('backend.layout.master')
@section('title', 'View Exam Questions List - Octophin')
@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>List of All Questions and It's Answers</h3>
                        </div>
                        @if(\App\Models\Question::where('exam_id',$exam->id)->count() < $exam->total_questions)
                            <a href="{{ url('exam/questions/add/'.$exam->exam_slug) }}" style="float: right" class="btn btn-sm btn-danger">Add New Question</a>
                        @endif
                    </div>

                    <div style="margin-top: 30px; margin-left: 30px">
                        <ol>
                            @forelse($questions as $question)
                                <div class="row">
                                    <div class="col-md-6 col-lg-6 col-12">
                                        <li style="font-size: 16px; text-transform: capitalize">
                                            <span>{{ $question->question_line }}</span>
                                            <span style="float: right; margin-right: 20px">{{ $question->mark_on_question }}</span>
                                        </li>
                                        <ul style="list-style: lower-alpha; margin-top: 10px">
                                            @foreach($question->options as $opt)
                                                <li>@if($opt->option_num == $question->answer_option) <span style="color: green; font-weight: bold">{{ $opt->option_line }}</span>@else {{ $opt->option_line }} @endif</li><br>
                                            @endforeach
                                        </ul>
                                        <a href="{{ url('exam/questions/edit/'.$question->id) }}" class="btn btn-info btn-sm" style="float: right">Edit Que</a>
                                        <br>
                                        <hr>
                                    </div>
                                </div>
                            @empty
                                <div>
                                    <h3>No Question Are Created To The Exam</h3>
                                </div>
                            @endforelse
                        </ol>



                    </div>



                </div>

            </div>
            <a href="{{ route('exams') }}" class="btn btn-warning">Back</a>
        </div>
    </div>

@endsection
