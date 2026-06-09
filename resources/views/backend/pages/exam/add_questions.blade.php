@extends('backend.layout.master')
@section('title', 'Add Question on Exam - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Add Questions</h3>
                        </div>
                        <a href="{{ route('exams') }}" style="float: right" class="btn btn-sm btn-danger">All Exams</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ route('store.questions') }}" method="post">
                            @csrf

                            <input type="hidden" name="exam_id" value="{{ $exam->id }}">


                                <div class="form-group">
                                    <label for="questionLine">Question Line</label>

                                        <textarea name="question_line" class="form-control"></textarea>
                                        <div class="row">
                                            <div class="col-md-7 col-lg-7">
                                                <div class="form-group">
                                                    <label for="optionLineOne">Option A</label>
                                                    <input type="text" name="option_line_1" class="form-control">

                                                    <label for="optionLineTwo">Option B</label>
                                                    <input type="text" name="option_line_2" class="form-control">

                                                    <label for="optionLineThree">Option C</label>
                                                    <input type="text" name="option_line_3" class="form-control">

                                                    <label for="optionLineFour">Option D</label>
                                                    <input type="text" name="option_line_4" class="form-control">

                                                    <label for="rightAnswer">Select Right Answer</label>
                                                    <select name="right_ans" style="width: 100%; padding: 7px; border-radius: 2px; border: 1px solid gray">
                                                        <option disabled selected>Right Answer</option>
                                                        <option value="1">Option A</option>
                                                        <option value="2">Option B</option>
                                                        <option value="3">Option C</option>
                                                        <option value="4">Option D</option>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label for="markOnQuestion">Mark On The Question</label>
                                                    <input type="number" class="form-control @error('mark_on_question') is-invalid @enderror" name="mark_on_question">
                                                    @error('mark_on_question')
                                                    <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                                    @enderror
                                                </div>

                                            </div>
                                        </div>

                                </div>

                            <button type="submit" class="btn btn-info">Add Question</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection

