@extends('backend.layout.master')

@section('title', 'Research Papers - Library - Octophin')

@section('main')

    <div id="main-wrapper">
        <div class="row">

            <div class="col-md-12">

                <div class="panel panel-white">
                    <div class="panel-heading clearfix">
                        <div class="panel-title">
                            <h3 class="text-center">'{{ $view->paper_title }}' Details</h3>
                        </div>

                    </div>
                    <div class="panel-body" style="margin-top: 25px">
                        <table class="table table-bordered">

                            <tr>
                                <th width="20%">Paper Title</th>
                                <td>{{ $view->paper_title }}</td>
                            </tr>

                            <tr>
                                <th>Author Name</th>
                                <td>{{ $view->user->name }}</td>
                            </tr>

                            <tr>
                                <th>Description</th>
                                <td><p>{{ $view->short_description }}</p></td>
                            </tr>

                            <tr>
                                <th>Cover Image</th>
                                <td><img src="{{ $view->cover_image }}" alt=""></td>
                            </tr>

                            <tr>
                                <th>Document File</th>
                                <td><a href="{{ $view->paper_document }}">File</a></td>
                            </tr>

                            <tr>
                                <th>Status</th>
                                <td>@if($view->status == 'active') <span class="badge badge-success">{{ $view->status }}</span> @else <span class="badge badge-warning">{{ $view->status }}</span> @endif</td>
                            </tr>
                        </table>

                        <a href="{{ route('library.paper') }}" class="btn btn-instagram">Back</a>
                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
