@extends('backend.layout.master')

@section('title', 'Edit Exam Info- Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3>Update Exam Details</h3>
                        </div>
                        <a href="{{ route('exams') }}" style="float: right" class="btn btn-sm btn-danger">All Exams</a>
                    </div>
                    <div class="panel-body" style="margin-top: 25px">

                        <form action="{{ url('exam/update/'.$edit->exam_slug) }}" method="post">
                            @csrf

                            <div class="form-group">
                                <label for="examTitle">Exam Title</label>
                                <input type="text" name="exam_title" class="form-control @error('exam_title') is-invalid @enderror" value="{{ $edit->exam_title}}">
                                @error('exam_title')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="totalQuestions">Total Questions</label>
                                <input type="number" name="total_questions" class="form-control @error('total_questions') is-invalid @enderror" value="{{ $edit->total_questions }}">
                                @error('total_questions')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="timeLimits">Time Limits</label>
                                <input type="number" name="time_limits" placeholder="enter time limits for exam in minute" class="form-control @error('time_limits') is-invalid @enderror" value="{{ $edit->time_limits }}">
                                @error('time_limits')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="examDate">Exam Date</label>
                                <input type="date" name="exam_date" class="@error('time_limits') is-invalid @enderror" value="{{ $edit->exam_date }}" style="padding: 7px; width: 100%; border: 1px solid #E2E2E2; border-radius: 2px">
                                @error('exam_date')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="passMark">Pass Mark</label>
                                <input type="text" name="pass_mark" class="form-control @error('pass_mark') is-invalid @enderror" value="{{ $edit->pass_mark }}">
                                @error('pass_mark')
                                <span class="invalid-feedback" role="alert">
                                        <strong style="color: red">{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div>
                                <label for="status">Question Status</label><br>
                                <input type="radio" name="status" value="enable" @if($edit->status == 'enable') checked @endif> Enable
                                <input type="radio" name="status" value="disable" @if($edit->status == 'disable') checked @endif> Disable
                            </div>
                            <br>


                            <button type="submit" class="btn btn-info">Update Exam</button>
                        </form>

                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
