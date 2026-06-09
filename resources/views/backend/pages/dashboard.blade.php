@extends('backend.layout.master')
@section('title', 'Admin Dashboard Panel - Octophin')
@section('main')

<div id="main-wrapper">
    <div class="row">


        @if(Auth::user()->role == 'admin' && Auth::user()->user_type == 'admin')

            <div class="col-md-3">
                <a href="" style="text-decoration: none; color: #5F5F5F;">
                    <div class="panel panel-white">
                        <div class="panel-heading clearfix">
                            <div class="panel-title">
                                <i class="icon-film"></i>
                                Magazines
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3">
                <a href="" style="text-decoration: none; color: #5F5F5F;">
                    <div class="panel panel-white">
                        <div class="panel-heading clearfix">
                            <div class="panel-title">
                                <i class="icon-book-open"></i>
                                Research Paper
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3">
                <a href="" style="text-decoration: none; color: #5F5F5F;">
                    <div class="panel panel-white">
                        <div class="panel-heading clearfix">
                            <div class="panel-title">
                                <i class="icon-notebook"></i>
                                News
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-3">
                <a href="" style="text-decoration: none; color: #5F5F5F;">
                    <div class="panel panel-white">
                        <div class="panel-heading clearfix">
                            <div class="panel-title">
                                <i class="icon-graduation"></i>
                                Courses
                            </div>
                        </div>
                    </div>
                </a>
            </div>


            <div class="col-md-3">
                <a href="{{ route('exams') }}" style="text-decoration: none; color: #5F5F5F;">
                    <div class="panel panel-white">
                        <div class="panel-heading clearfix">
                            <div class="panel-title">
                                <i class="icon-film"></i>
                                Exam Module
                            </div>
                        </div>
                    </div>
                </a>
            </div>

        @elseif(Auth::user()->role == 'admin' && Auth::user()->user_type == 'admin')
            <div class="col-md-3">
                <a href="{{ route('exams') }}" style="text-decoration: none; color: #5F5F5F;">
                    <div class="panel panel-white">
                        <div class="panel-heading clearfix">
                            <div class="panel-title">
                                <i class="icon-film"></i>
                                Exam Module
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endif    



    </div>
</div>

@endsection
