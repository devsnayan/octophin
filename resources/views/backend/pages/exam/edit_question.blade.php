@extends('backend.layout.master')
@section('title', 'View Exam Questions List - Octophin')
@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Edit Question</h3>
                        </div>

                    </div>

                    <div style="margin-top: 30px; margin-left: 30px">
                        <ol>

                            <form action="{{ url('exam/question/update/'.$que->id) }}" method="post">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 col-lg-6 col-12">

                                        <div class="form-group">
                                            <label for="questionLine">Question Line</label>
                                            <textarea class="form-control" name="question_line">{{ $que->question_line }}</textarea>
                                        </div>

                                        <br>
                                        <ul style="list-style: lower-alpha; margin-top: 10px">
                                            @foreach($que->options as $key => $opt)
                                                <li><input type="text" class="form-control" name="option_line_{{ $key+1 }}" value="{{ $opt->option_line }}"></li>
                                                <br>
                                            @endforeach
                                        </ul>
                                        <br>

                                        <div class="form-group">
                                            <label for="rightAnswer">Update Answer Option</label>
                                            <select name="answer_option" style="width: 100%; padding: 7px; border-radius: 2px; border: 1px solid gray">
                                                @if($que->answer_option == 1)
                                                    <option value="1" selected>Option A</option>
                                                    <option value="2">Option B</option>
                                                    <option value="3">Option C</option>
                                                    <option value="4">Option D</option>
                                                @endif

                                                @if($que->answer_option == 2)
                                                    <option value="1">Option A</option>
                                                    <option value="2" selected>Option B</option>
                                                    <option value="3">Option C</option>
                                                    <option value="4">Option D</option>
                                                @endif
                                                @if($que->answer_option == 3)
                                                    <option value="1">Option A</option>
                                                    <option value="2">Option B</option>
                                                    <option value="3" selected>Option C</option>
                                                    <option value="4">Option D</option>
                                                @endif
                                                @if($que->answer_option == 4)
                                                    <option value="1">Option A</option>
                                                    <option value="2">Option B</option>
                                                    <option value="3">Option C</option>
                                                    <option value="4" selected>Option D</option>
                                                @endif

                                            </select>
                                        </div>

                                        <br>


                                        <div class="form-group">
                                            <label for="questionMark">Question Mark</label>
                                            <input type="number" class="form-control" name="mark_on_question" value="{{ $que->mark_on_question }}">
                                        </div>


                                        <button class="btn btn-success">Update Question</button>
                                    </div>
                                </div>
                            </form>



                        </ol>



                    </div>



                </div>

            </div>
            <a href="{{ route('exams') }}" class="btn btn-warning">Back</a>
        </div>
    </div>

@endsection
