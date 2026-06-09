@extends('backend.layout.master')
@section('title', 'Exam All Result - Octophin')
@section('main')

<div id="main-wrapper">
    <div class="row">

        @foreach($exams as $exam)
            <div class="col-md-3">
                <a href="{{ url('exam/result/'.$exam->exam_slug) }}" style="text-decoration: none; color: #5F5F5F;">
                    <div class="panel panel-white">
                        <div class="panel-heading clearfix">
                            <div class="panel-title">
                                <i class="icon-film"></i>
                                {{ $exam->exam_title }}
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach


    </div>
</div>

@endsection
